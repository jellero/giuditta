<?php
// Collegamento al negozio Shopify (Storefront API).
// Il token Storefront è pubblico per natura (era già nel vecchio sito, nel Buy Button):
// permette solo di leggere i prodotti e creare carrelli, non di vedere ordini o clienti.
declare(strict_types=1);

const SHOPIFY_DOMAIN = 'giudittateresa.myshopify.com';
const SHOPIFY_TOKEN = 'dc45250d44dd1b3b4a438f8b850455a0';
const SHOPIFY_API = '2025-01';
const SHOPIFY_CACHE_TTL = 600; // secondi: prezzi e disponibilità vengono riletti da Shopify ogni 10 minuti

class ShopifyError extends Exception {}

function shopify_gid(string $variant): string { return 'gid://shopify/ProductVariant/' . $variant; }

/** Esegue una query GraphQL sulla Storefront API. */
function shopify_query(string $query, array $vars = [], int $timeout = 15): array {
    $url = 'https://' . SHOPIFY_DOMAIN . '/api/' . SHOPIFY_API . '/graphql.json';
    $payload = json_encode(['query' => $query, 'variables' => (object) $vars], JSON_UNESCAPED_UNICODE);
    $headers = ['Content-Type: application/json', 'Accept: application/json', 'X-Shopify-Storefront-Access-Token: ' . SHOPIFY_TOKEN];
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST => true, CURLOPT_POSTFIELDS => $payload, CURLOPT_HTTPHEADER => $headers,
            CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => $timeout, CURLOPT_CONNECTTIMEOUT => 5,
        ]);
        // Su Windows PHP spesso non ha i certificati: usa quelli del sistema
        if (PHP_OS_FAMILY === 'Windows' && defined('CURLSSLOPT_NATIVE_CA')) curl_setopt($ch, CURLOPT_SSL_OPTIONS, CURLSSLOPT_NATIVE_CA);
        $resp = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        if ($resp === false) error_log('Shopify curl: ' . curl_error($ch));
        curl_close($ch);
    } else {
        $ctx = stream_context_create(['http' => ['method' => 'POST', 'header' => implode("\r\n", $headers), 'content' => $payload, 'timeout' => $timeout, 'ignore_errors' => true]]);
        $resp = @file_get_contents($url, false, $ctx);
        $status = 0;
        foreach ($http_response_header ?? [] as $h) if (preg_match('#^HTTP/\S+ (\d{3})#', $h, $m)) $status = (int) $m[1];
    }
    $data = is_string($resp) ? json_decode($resp, true) : null;
    if ($status !== 200 || !is_array($data) || !empty($data['errors']) || !isset($data['data'])) {
        error_log('Shopify error ' . $status . ' ' . substr((string) $resp, 0, 500));
        throw new ShopifyError('Shopify non risponde.');
    }
    return $data['data'];
}

/** Prezzi e disponibilità attuali delle varianti, letti da Shopify (con cache su file). */
function shopify_variants(): ?array {
    $dir = __DIR__ . '/dati';
    $file = $dir . '/shopify-cache.json';
    $cached = is_file($file) ? json_decode((string) file_get_contents($file), true) : null;
    if (is_array($cached) && ($cached['t'] ?? 0) > time() - SHOPIFY_CACHE_TTL) return $cached['v'];
    try {
        $d = shopify_query('{ products(first: 100) { edges { node { variants(first: 20) { edges { node { id availableForSale price { amount } } } } } } } }', [], 5);
        $v = [];
        foreach ($d['products']['edges'] as $p) {
            foreach ($p['node']['variants']['edges'] as $x) {
                $n = $x['node'];
                $id = substr($n['id'], strrpos($n['id'], '/') + 1);
                $v[$id] = ['cents' => (int) round(((float) $n['price']['amount']) * 100), 'ok' => (bool) $n['availableForSale']];
            }
        }
        if (!is_dir($dir)) @mkdir($dir, 0750, true);
        @file_put_contents($file, json_encode(['t' => time(), 'v' => $v]), LOCK_EX);
        return $v;
    } catch (ShopifyError $e) {
        // Shopify irraggiungibile: usiamo l'ultima copia salvata, anche se vecchia
        return is_array($cached) ? $cached['v'] : null;
    }
}

/**
 * Allinea il catalogo a Shopify: il prezzo mostrato è sempre quello che il cliente pagherà.
 * Un prodotto senza variante Shopify (o esaurito / non pubblicato) non è acquistabile online.
 */
function shopify_apply(array &$cat): void {
    $live = shopify_variants();
    foreach ($cat['products'] as &$p) {
        $vid = (string) ($p['shopify_variant'] ?? '');
        if ($vid === '') { if (has_price($p)) $p['available'] = false; continue; }
        if ($live === null) continue; // nessun dato: restano i valori di catalog.json
        if (!isset($live[$vid])) { $p['available'] = false; continue; }
        $p['price_cents'] = $live[$vid]['cents'];
        if (!$live[$vid]['ok']) $p['available'] = false;
    }
    unset($p);
}

/** Crea il carrello su Shopify e restituisce l'indirizzo del checkout. */
function shopify_checkout_url(array $priced): string {
    $d = $priced['delivery'];
    $tipo = ['ship' => 'Spedizione con corriere', 'local' => 'Consegna diretta in Friuli', 'pickup' => 'Ritiro in laboratorio ad Azzida'][$d['mode']];
    $attrs = [['key' => 'Consegna', 'value' => $tipo]];
    $note = $tipo;
    if (!empty($d['date'])) {
        $attrs[] = ['key' => $d['mode'] === 'pickup' ? 'Giorno di ritiro' : 'Giorno di consegna', 'value' => format_date($d['date']) . ' (' . $d['date'] . ')'];
        $note .= ' — ' . format_date($d['date']);
    }
    if ($d['mode'] === 'local') {
        $attrs[] = ['key' => 'CAP', 'value' => $d['cap']];
        $attrs[] = ['key' => 'Zona', 'value' => $d['zone']['name']];
        $note .= ' — CAP ' . $d['cap'] . ' (' . $d['zone']['name'] . ')';
    }
    $lines = [];
    foreach ($priced['lines'] as $l) {
        $lines[] = ['merchandiseId' => shopify_gid((string) $l['product']['shopify_variant']), 'quantity' => $l['qty']];
    }
    $q = 'mutation($i: CartInput!) { cartCreate(input: $i) { cart { checkoutUrl } userErrors { message } } }';
    $res = shopify_query($q, ['i' => ['lines' => $lines, 'attributes' => $attrs, 'note' => $note]]);
    $c = $res['cartCreate'] ?? [];
    if (!empty($c['userErrors']) || empty($c['cart']['checkoutUrl'])) {
        error_log('Shopify cartCreate: ' . json_encode($c['userErrors'] ?? null, JSON_UNESCAPED_UNICODE));
        throw new ShopifyError('Uno dei prodotti non è al momento disponibile su Shopify.');
    }
    $url = (string) $c['cart']['checkoutUrl'];
    if (strpos($url, 'https://') !== 0) throw new ShopifyError('Shopify non risponde.');
    // Come il Buy Button del sito attuale: con il canale buy_button il checkout funziona
    // anche con il piano Starter (negozio online chiuso da password).
    return $url . (strpos($url, '?') === false ? '?' : '&') . 'channel=buy_button&_fd=0';
}
