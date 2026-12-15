<?php
declare(strict_types=1);
require __DIR__ . '/inc/layout.php';
page_start('Informativa privacy', 'Come Giuditta Teresa tratta i dati personali di chi visita il sito, scrive dai moduli, si iscrive alla newsletter o acquista.');
$addr = $BIZ['street'] . ', ' . $BIZ['zip'] . ' ' . $BIZ['city'] . ' (' . $BIZ['prov'] . ')';
?>
<section class="page-hero"><div class="wrap prose">
  <span class="eyebrow">Informazioni</span>
  <h1>Informativa privacy</h1>
  <p>Ai sensi degli articoli 13 e 14 del Regolamento (UE) 2016/679 ("GDPR"). Ultimo aggiornamento: 15 dicembre 2026.</p>

  <h2>Titolare del trattamento</h2>
  <p>Giuditta Teresa — <?= e($addr) ?> — P. IVA <?= e($BIZ['vat']) ?><br>
  Email <a href="mailto:<?= e($BIZ['email']) ?>"><?= e($BIZ['email']) ?></a> — tel. <a href="<?= e(tel()) ?>"><?= e($BIZ['phone_display']) ?></a></p>

  <h2>Quali dati trattiamo e perché</h2>

  <h3>1. Richieste dai moduli del sito</h3>
  <p>Quando ci scrivi dalle pagine Contatti, Aziende o Ristorazione trattiamo i dati che inserisci (nome, email, telefono, nome dell'attività, partita IVA, comune, messaggio e dettagli della richiesta) per risponderti e, se lo chiedi, prepararti un'offerta.</p>
  <ul>
    <li><b>Base giuridica:</b> esecuzione di misure precontrattuali su tua richiesta (art. 6.1.b GDPR).</li>
    <li><b>Conservazione:</b> fino a 24 mesi dall'ultimo contatto; se nasce un rapporto commerciale, per la durata del rapporto e degli obblighi di legge.</li>
    <li>La richiesta ci arriva per email e una copia è salvata in un archivio protetto sul server del sito, non accessibile dal web.</li>
  </ul>

  <h3>2. Newsletter</h3>
  <p>Se ti iscrivi trattiamo il tuo indirizzo email per inviarti novità, prodotti di stagione e iniziative.</p>
  <ul>
    <li><b>Base giuridica:</b> il tuo consenso (art. 6.1.a GDPR), che puoi revocare in ogni momento scrivendoci o rispondendo a una nostra email.</li>
    <li><b>Conservazione:</b> fino alla revoca del consenso.</li>
  </ul>

  <h3>3. Ordini e pagamenti</h3>
  <p>Il carrello è sul nostro sito; il pagamento avviene sulla pagina sicura del nostro negozio <b>Shopify</b>. Lì inserisci nome, indirizzo di consegna e fatturazione, email, telefono e i dati di pagamento. Nel carrello indichi anche il tipo di consegna, il giorno e il CAP, che arrivano a noi insieme all'ordine.</p>
  <ul>
    <li><b>Base giuridica:</b> esecuzione del contratto di vendita (art. 6.1.b) e obblighi fiscali e contabili (art. 6.1.c).</li>
    <li><b>Conservazione:</b> i documenti fiscali per 10 anni, come previsto dalla legge; gli altri dati dell'ordine per il tempo necessario a gestire consegna, assistenza e garanzie.</li>
    <li>I dati della carta o del conto di pagamento sono trattati da Shopify e dai fornitori di pagamento (ad esempio PayPal): <b>noi non li vediamo e non li conserviamo</b>.</li>
    <li>Shopify International Limited (Irlanda) tratta i dati dell'ordine per nostro conto: <a href="https://www.shopify.com/it/legal/privacy" rel="noopener" target="_blank">informativa privacy di Shopify</a>.</li>
  </ul>

  <h3>4. Statistiche di visita (Google Analytics)</h3>
  <p>Solo se lo accetti nel banner dei cookie usiamo Google Analytics 4 di Google Ireland Limited per sapere, in forma aggregata, quante persone visitano il sito, quali pagine leggono e quali prodotti aggiungono al carrello. Non usiamo questi dati per pubblicità e non li incrociamo con altri dati.</p>
  <ul>
    <li><b>Base giuridica:</b> il tuo consenso (art. 6.1.a GDPR), revocabile in ogni momento da "Preferenze cookie" in fondo a ogni pagina.</li>
    <li><b>Conservazione:</b> secondo le impostazioni di Google Analytics, al massimo 14 mesi.</li>
    <li>Dettagli nella <a href="cookie.php">cookie policy</a>.</li>
  </ul>

  <h3>5. Dati di navigazione</h3>
  <p>Il server che ospita il sito registra in automatico alcuni dati tecnici delle richieste (indirizzo IP, data e ora, pagina richiesta, browser) per garantirne il funzionamento e la sicurezza.</p>
  <ul>
    <li><b>Base giuridica:</b> legittimo interesse alla sicurezza del sito (art. 6.1.f).</li>
    <li><b>Conservazione:</b> secondo i tempi tecnici del fornitore di hosting, di norma non oltre pochi mesi.</li>
  </ul>

  <h2>A chi comunichiamo i dati</h2>
  <p>Non vendiamo né cediamo i tuoi dati. Possono trattarli, solo per le finalità sopra indicate:</p>
  <ul>
    <li>il fornitore di hosting del sito e della posta elettronica;</li>
    <li>Shopify e i fornitori di pagamento, per gli ordini;</li>
    <li>i corrieri, per la consegna dei pacchi;</li>
    <li>Google, per le statistiche, solo con il tuo consenso;</li>
    <li>il nostro commercialista e le autorità, quando previsto dalla legge.</li>
  </ul>
  <p>Alcuni di questi fornitori (Shopify, Google, PayPal) possono trasferire dati fuori dall'Unione Europea: avviene sulla base della decisione di adeguatezza UE-USA (Data Privacy Framework) o delle clausole contrattuali tipo approvate dalla Commissione europea.</p>

  <h2>I tuoi diritti</h2>
  <p>Puoi chiederci in ogni momento di accedere ai tuoi dati, correggerli, cancellarli, limitarne il trattamento, riceverli in un formato leggibile (portabilità) e opporti al trattamento basato sul legittimo interesse; puoi revocare i consensi dati, senza effetti su quanto fatto prima della revoca. Scrivi a <a href="mailto:<?= e($BIZ['email']) ?>"><?= e($BIZ['email']) ?></a>: rispondiamo entro un mese.</p>
  <p>Se ritieni che il trattamento non sia corretto puoi presentare reclamo al <a href="https://www.garanteprivacy.it" rel="noopener" target="_blank">Garante per la protezione dei dati personali</a>.</p>

  <h2>Obbligatorietà</h2>
  <p>I dati contrassegnati come obbligatori nei moduli e nel checkout servono per risponderti o per consegnare l'ordine: senza di essi non possiamo farlo. Il consenso alla newsletter e alle statistiche è facoltativo.</p>
</div></section>
<?php page_end();
