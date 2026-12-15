<?php
// POST checkout.php  { items: [{id, qty}], delivery: {mode, cap, date} }  ->  { url }
// Ricontrolla prezzi e consegna, crea il carrello su Shopify e restituisce l'indirizzo del checkout.
declare(strict_types=1);
require __DIR__ . '/inc/config.php';
require __DIR__ . '/inc/order.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function reply(int $status, array $body): void {
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') reply(405, ['error' => 'Metodo non consentito.']);

$raw = (string) file_get_contents('php://input', false, null, 0, 20000);
$body = json_decode($raw, true);
if (!is_array($body)) reply(400, ['error' => 'Richiesta non valida.']);

$d = is_array($body['delivery'] ?? null) ? $body['delivery'] : [];
try {
    $priced = price_cart($CAT, $body['items'] ?? null, [
        'mode' => is_string($d['mode'] ?? null) ? $d['mode'] : 'ship',
        'cap' => is_string($d['cap'] ?? null) ? $d['cap'] : '',
        'date' => is_string($d['date'] ?? null) ? $d['date'] : '',
    ]);
} catch (OrderError $ex) {
    reply(400, ['error' => $ex->getMessage()]);
}

try {
    $url = shopify_checkout_url($priced);
} catch (ShopifyError $ex) {
    reply(502, ['error' => $ex->getMessage()]);
}
reply(200, ['url' => $url]);
