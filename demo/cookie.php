<?php
declare(strict_types=1);
require __DIR__ . '/inc/layout.php';
page_start('Cookie policy', 'Quali cookie e strumenti di memorizzazione usa il sito di Giuditta Teresa e come gestire il consenso.');
?>
<section class="page-hero"><div class="wrap prose">
  <span class="eyebrow">Informazioni</span>
  <h1>Cookie policy</h1>
  <p>Ultimo aggiornamento: 15 dicembre 2026. Titolare: Giuditta Teresa, P. IVA <?= e($BIZ['vat']) ?> — <a href="mailto:<?= e($BIZ['email']) ?>"><?= e($BIZ['email']) ?></a>. Per tutto il resto vedi l'<a href="privacy.php">informativa privacy</a>.</p>

  <h2>In breve</h2>
  <p>Il sito non usa cookie di profilazione né pubblicità. Usa solo strumenti tecnici necessari al carrello e, <b>se lo accetti</b>, i cookie di Google Analytics per le statistiche di visita. I caratteri tipografici sono caricati dal nostro server: nessun dato viene inviato a terzi per mostrarli.</p>

  <h2>Strumenti tecnici (sempre attivi)</h2>
  <p>Non sono cookie ma dati salvati nel tuo browser (localStorage), che restano sul tuo dispositivo e non vengono inviati a nessuno finché non vai al pagamento. Servono a far funzionare il carrello e non richiedono consenso.</p>
  <table class="zones">
    <thead><tr><th>Nome</th><th>A cosa serve</th><th>Durata</th></tr></thead>
    <tbody>
      <tr><td><code>gt_cart_v1</code></td><td>Prodotti e quantità nel carrello</td><td>Finché non svuoti il carrello o completi l'ordine</td></tr>
      <tr><td><code>gt_delivery_v1</code></td><td>Modalità di consegna, CAP e giorno scelti</td><td>Finché non li cambi</td></tr>
      <tr><td><code>gt_consent_v1</code></td><td>La tua scelta sul banner dei cookie</td><td>Finché non la cambi</td></tr>
    </tbody>
  </table>

  <h2>Statistiche (solo con il tuo consenso)</h2>
  <p>Google Analytics 4 di Google Ireland Limited: ci dice in forma aggregata quante visite riceve il sito, da dove arrivano, quali pagine e prodotti interessano. Non è usato per pubblicità.</p>
  <table class="zones">
    <thead><tr><th>Nome</th><th>A cosa serve</th><th>Durata</th></tr></thead>
    <tbody>
      <tr><td><code>_ga</code></td><td>Distinguere i visitatori in modo anonimo</td><td>2 anni</td></tr>
      <tr><td><code>_ga_BS7T1N8XSW</code></td><td>Mantenere lo stato della visita</td><td>2 anni</td></tr>
    </tbody>
  </table>
  <p>Informazioni di Google: <a href="https://policies.google.com/technologies/partner-sites?hl=it" rel="noopener" target="_blank">come Google usa i dati dei siti che usano i suoi servizi</a>.</p>

  <h2>Pagamento su Shopify</h2>
  <p>Quando vai al pagamento passi sulla pagina sicura del nostro negozio Shopify (giudittateresa.myshopify.com), che usa i propri cookie tecnici e di sicurezza per gestire il checkout: <a href="https://www.shopify.com/it/legal/cookies" rel="noopener" target="_blank">cookie policy di Shopify</a>.</p>

  <h2>Come cambiare la tua scelta</h2>
  <?php if (GA_ID !== '' && !DEMO): ?>
  <p><a href="#" class="btn btn-ghost" data-cookie-prefs>Apri le preferenze cookie</a></p>
  <?php endif; ?>
  <p>Puoi cambiare idea in ogni momento dal link "Preferenze cookie" in fondo a ogni pagina. Se rifiuti, i cookie di Google Analytics già salvati vengono cancellati. Puoi anche cancellare cookie e dati dei siti dalle impostazioni del tuo browser.</p>
</div></section>
<?php page_end();
