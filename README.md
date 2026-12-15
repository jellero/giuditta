# Giuditta Teresa — sito e negozio online (PHP)

Sito in **PHP semplice**, senza database. Funziona su qualsiasi hosting
con PHP 7.4 o superiore (Aruba, Register, SiteGround…), anche dentro una sottocartella.
Il carrello è quello del sito; il **pagamento avviene sul negozio Shopify esistente**
(`giudittateresa.myshopify.com`): ordini, email ai clienti, pagamenti e fatture restano in Shopify.

```
demo/                         ← tutto il sito: si carica così com'è sull'hosting
  index.php, shop.php, prodotto.php?p=…, consegna-in-friuli.php, ristorazione.php,
  aziende.php, la-nostra-storia.php, premi-e-stampa.php, contatti.php,
  condizioni-di-vendita.php, grazie.php, grazie-richiesta.php, 404.php, sitemap.php
  checkout.php                ← controlla carrello e consegna, crea il carrello Shopify
  invia.php                   ← riceve i moduli: email + copia in inc/dati/*.csv
  assets/                     ← style.css, cart.js
  img/                        ← fotografie
  inc/                        ← NON accessibile dal web (.htaccess)
    catalog.json              ← prodotti, prezzi, spedizione, zone   ← si modifica qui
    config.php                ← dati azienda, DEMO on/off, email che riceve i moduli
    shopify.php               ← collegamento a Shopify (dominio e token pubblico Storefront)
    order.php, layout.php, content.php
```

## 1. Mettere online la demo (senza toccare il sito attuale)

1. Con FTP (FileZilla) o il file manager dell'hosting, carica la cartella `demo/` nella
   cartella principale del sito (di solito `public_html/` o `www/`).
2. Apri **https://www.giudittateresa.com/demo/** — il sito vecchio resta dov'è.
3. In modalità demo (`DEMO = true` in `inc/config.php`) le pagine non vengono indicizzate da
   Google e in alto compare la fascia "Anteprima".

## 2. Shopify: cosa deve essere attivo

Il sito legge da Shopify **prezzi e disponibilità** (ogni 10 minuti) e, al momento di pagare,
crea un carrello Shopify e porta il cliente al checkout di Shopify.

1. Funziona con il piano **Starter** e il negozio online chiuso da password: il sito usa il
   canale *Buy Button*, come i pulsanti "Acquista" del sito attuale. Non va cambiato niente.
2. Ogni prodotto venduto deve essere **attivo e pubblicato** sul canale *Buy Button* (o *Headless*).
   Un prodotto esaurito o non pubblicato sparisce dal carrello del sito da solo.
3. **Spedizioni** (*Impostazioni → Spedizione e consegna*), allineate a quanto il sito mostra nel carrello:
   - Corriere Italia: 12,00 €, gratis sopra 120,00 €;
   - **Consegna locale** attiva per i CAP delle zone in `catalog.json`: 5,00 €, gratis sopra 40,00 €;
   - **Ritiro in negozio** attivo presso il laboratorio di Azzida.
   Se consegna locale e ritiro non sono attivi, Shopify fa pagare il corriere anche a chi li ha scelti.
4. Tipo di consegna, giorno, CAP e zona scelti nel sito arrivano nell'ordine Shopify come
   **attributi** e **nota** dell'ordine (li vedi nel dettaglio dell'ordine).

Un prodotto si collega a Shopify con il campo `shopify_variant` in `catalog.json`
(il numero finale dell'ID variante). Senza quel campo il prodotto non è acquistabile online.

## 3. Quando la demo diventa il sito ufficiale

Non c'è niente da modificare nei file: il sito capisce da solo dove si trova.

| | demo.giudittateresa.com | www.giudittateresa.com |
|---|---|---|
| Google | non indicizza (noindex + robots.txt) | indicizza, mappa in `sitemap.php` |
| Fascia "Anteprima" | sì | no |
| Google Analytics + banner cookie | no | sì (G-BS7T1N8XSW, solo dopo il consenso) |

Già incluso in `.htaccess`:
- redirect 301 di **tutti i 63 vecchi indirizzi** Drupal verso le pagine nuove
  (stesso contenuto di `redirect-dal-vecchio-sito.htaccess`);
- `giudittateresa.com` → `www.giudittateresa.com`;
- le vecchie pagine di prova (copia, test, dio, mysql, dat) rispondono "non esiste più".

Il giorno del cambio:
1. Salva una copia completa del sito vecchio e del suo database.
2. Svuota la cartella principale del sito e carica **il contenuto** di `demo/` (non la cartella).
3. Prova: `https://www.giudittateresa.com/delivery-food/la-gubana` deve portare alla scheda della Gubana.
4. Search Console: invia `https://www.giudittateresa.com/sitemap.php`; dopo qualche giorno controlla
   *Pagine* per eventuali errori 404.
5. Analytics → Tempo reale: aprendo il sito e accettando i cookie deve comparire la tua visita.
6. Privacy e cookie sono pagine del sito (`privacy.php`, `cookie.php`), aggiornate a Shopify, moduli,
   newsletter e Google Analytics: non serve più iubenda. Falle rileggere al consulente.

## Modificare prodotti, prezzi, zone

Apri `demo/inc/catalog.json` con un editor di testo (es. Notepad++), salva, ricarica via FTP.
Nessuna compilazione: la modifica è subito online.

- Prezzi in centesimi: 24,00 € = `2400`.
- `available`: `true` in vendita, `false` nascosto dal carrello.
- `local_only: true`: dolce fresco, solo consegna in Friuli o ritiro.
- `local_delivery.zones`: CAP e giorni (0 = domenica … 6 = sabato).
- `closed_dates`: festivi e ferie.

Il **prezzo** dei prodotti collegati a Shopify si cambia **in Shopify**: il sito lo legge da lì
(il valore in `catalog.json` serve solo se Shopify non risponde). Il cliente paga sempre il prezzo
di Shopify: chi manomette il browser non può cambiarlo.

## Prima di andare online (obbligatorio)

- [ ] Verificare in Shopify i costi di spedizione, consegna in Friuli e ritiro (vedi sezione 2).
- [ ] **Strucchi 300 g** non c'è su Shopify: crearlo e mettere la variante in `catalog.json`, oppure lasciarlo fuori.
- [ ] Testi della **Cucciola** (nuova su Shopify) da rileggere.
- [ ] **Prezzi da inserire**: Tronco, Mini Gubana, Focaccia, Torta Silvana (finché mancano: "su prenotazione").
- [ ] **Ingredienti, allergeni, conservazione** per ogni prodotto (Reg. UE 1169/2011).
- [ ] **Zone, CAP, giorni, costi** della consegna in Friuli; giorni di ritiro; `closed_dates`.
- [ ] Rileggere le promesse: spedizione lun–mer, biglietto a mano, offerta aziende e ristorazione.
- [ ] Far verificare le condizioni di vendita al consulente; far rileggere `privacy.php` e `cookie.php`.
- [ ] Link Instagram in `inc/config.php`.

## Gestire ordini e richieste

- **Ordini**: pannello o app Shopify → *Ordini*. Per ogni ordine: prodotti, indirizzo, telefono
  e, nelle *note/attributi*, tipo di consegna, giorno, CAP e zona scelti nel sito.
- **Moduli** (ristorazione, aziende, contatti, newsletter): arrivano per email a `EMAIL_ORDINI`
  e sono sempre salvati anche in `inc/dati/*.csv` (scaricabili via FTP, si aprono con Excel).
  Se le email non arrivano, chiedi all'hosting di abilitare la funzione `mail()` di PHP.
- **Codici sconto per i social**: Shopify → *Sconti* → codice (il cliente lo inserisce nel checkout).

## Provare sul proprio PC

Con PHP installato:
```
php -S localhost:8081 -t demo
```
