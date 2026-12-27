# CHANGELOG NSINFO FOR [DOLIBARR ERP CRM](https://www.dolibarr.org)

## 24.1.5 - 27/12/2026
- Azioni di massa, standard dei moduli NS INFO: barra `nsinfoMassBar()` flottante in fondo allo schermo appena si seleziona una riga (numero, menu, scelta e conferma, «Deseleziona tutto»); casella «Seleziona tutto» per tabella `nsinfoMassAll()`

## 24.1.4 - 27/12/2026
- Scheda Informazioni: link al negozio NSINFO (store.ns-info.fr) accanto al Dolistore

## 24.1.3 - 24/12/2026
- Prestazioni: i CSS del framework non bloccano più la sessione e restano nella cache del browser. Dopo l'aggiornamento, premere Ctrl+F5 una volta.
- Pagina ChangeLog dei moduli multilingue: ChangeLog-<langue>.md del modulo (es. ChangeLog-de_DE.md) visualizzato nella lingua dell'utente, altrimenti ChangeLog.md
- ChangeLog e presentazione di nsinfo tradotti in inglese, tedesco, spagnolo e italiano
- Sicurezza: il link di ritorno delle pagine ChangeLog, Informazioni e Traduzioni accetta solo indirizzi interni
- Backup dei parametri: anche i dati propri di un modulo (tabelle) vengono inclusi nel JSON quando il modulo fornisce <module>CfgExportData() e <module>CfgImportData() (casella « Includi i dati del modulo » selezionata per impostazione predefinita, con il numero di record; l'intera importazione viene annullata se i dati non possono essere salvati)

## 24.1.1 - 11/12/2026
- Impostazioni, tipo « shortcut »: il messaggio di rifiuto di una combinazione mostra di nuovo la combinazione digitata (%s conservato nei testi passati al browser)
- js/shortcut.js: intestazione di copyright completata

## 24.1.0 - 08/12/2026
- Impostazioni: nuovo tipo « shortcut » (scorciatoia da tastiera): acquisizione della combinazione, rifiuto delle combinazioni usate dal browser, dal sistema o da Dolibarr (tasti di accesso), pulsante « Proponi » che salva una combinazione libera; js/shortcut.js (window.nsinfoShortcut.combo / match / refusal) riutilizzabile dai moduli; un'acquisizione in corso viene annullata da un nuovo clic, da « Proponi », da un clic fuori dall'impostazione o da Esc
- Pagine ChangeLog e Informazioni dei moduli: descrittore trovato indipendentemente dalle maiuscole del nome del file (es. modProjectPro.class.php)
- Pagine ChangeLog e Informazioni dei moduli: costanti lette con getDolGlobalString() / getDolGlobalInt() e diritto della GMAO verificato con hasRight() (niente più accesso diretto a $conf->global né a $user->rights)
- Configurazione > Moduli (Moduli/applicazioni disponibili): logo del framework a destra della barra dei filtri, accesso rapido alle impostazioni di NSINFO - Framework (hook adminmodules)
- Impostazioni: due opzioni per le e-mail, « allega al messaggio le immagini incollate nel testo » (firme con logo incollato: niente più quadrato con croce rossa in Outlook) e « allega al messaggio le immagini dei media »; attivano le costanti Dolibarr MAIN_MAIL_ADD_INLINE_IMAGES_IF_DATA e MAIN_MAIL_ADD_INLINE_IMAGES_IF_IN_MEDIAS
- Codice: commenti tradotti in francese, intestazione di css/nsinfostatus.css.php corretta

## 24.0.12 - 04/12/2026
- Pagina Informazioni del modulo GMAO: menzione « Con la partecipazione di Régis Pailhes (ADEO EXPO) » di nuovo visualizzata con le versioni precedenti di GMAO (testo fornito da NSINFO nelle cinque lingue)
- Tempi di caricamento: versione di Font Awesome di Dolibarr letta una sola volta per pagina (nsinfoDolibarrFontAwesomeVersion, chiamata per ogni icona da nsinfoFaIcon), invece di una lettura della cartella del tema per ogni icona
- Codice e file di lingua: commenti del codice tradotti in francese

## 24.0.10 - 01/12/2026
- Moduli NSINFO (scheda « Attivati »): un clic sul nome del modulo o sulla nuova colonna « Impostazioni » apre la pagina delle impostazioni del modulo in una nuova scheda
- Lingue: messaggio « parametro(i) azzerato(i) » del backup dei parametri tradotto in tedesco, spagnolo e italiano (chiave NsinfoCfgReset)
- Codice e file di lingua: commenti del codice tradotti in francese, intestazioni dei file corrette (nome del file e modulo)

## 24.0.7 - 25/11/2026
- Codice: commenti del codice tradotti in francese

## 24.0.6 - 24/11/2026
- Nuova scheda « Moduli NS INFO » nelle impostazioni di nsinfo: elenco dei moduli NS INFO installati (icona, nome, cartella, versione, stato), attivazione / disattivazione di ogni modulo, ricaricamento (disattivare e riattivare, impostazioni conservate) di un modulo o di tutti i moduli attivi con un clic (« Ricarica i moduli attivi »: i moduli disattivati non vengono toccati), in due sotto-schede verticali: moduli attivati e moduli disattivati (un modulo attivato o disattivato passa nell'altra sotto-scheda), attivazione dei moduli disattivati con un clic
- Moduli NS INFO: date dell'ultima installazione (attivazione, dalla scheda o dall'elenco dei moduli di Dolibarr), dell'ultimo aggiornamento (cambio di versione rilevato) e dell'ultima riattivazione (ricaricamento) di ogni modulo, conservate nella nuova tabella llx_nsinfo_modhistory (oggetto ModuleBuilder Modhistory); elenchi nel formato degli elenchi di Dolibarr: riga di ricerca (nome, cartella o descrizione; versione), colonne ordinabili (modulo, versione, date), cartella e descrizione sotto il nome del modulo
- Amministrazione: icone Font Awesome 7 colorate (schede Impostazioni / ChangeLog / Informazioni su nsinfo, sotto-schede della traduzione e del backup dei parametri, icona ↺ di ripristino predefinito di tutti i moduli, link dei servizi di traduzione) invece delle icone grigie o di Font Awesome di Dolibarr
- Logo del modulo: badge in rosso (disco rosso, pezzi del puzzle invariati) invece che viola
- Nome del modulo nell'elenco dei moduli: « NSINFO - Framework » (invece di « Nsinfo »), nelle cinque lingue
- Commenti del codice tradotti in francese (selettore di periodo, media, modello ODT)

## 24.0.5 - 24/11/2026
- Nuova funzione `nsinfoCanSetup($module)`: accesso alle impostazioni di un modulo per un amministratore o per un utente con il diritto `setup` / `write` del modulo; le schede condivise ChangeLog, Informazioni e Backup dei parametri la usano (la Traduzione automatica resta riservata agli amministratori: tocca le chiavi API comuni a tutti i moduli); nome del modulo filtrato in ChangeLog e Informazioni prima dell'inclusione dei suoi file (un modulo può così aprire le proprie impostazioni senza i diritti di amministratore di Dolibarr)
- Commenti del codice ancora in inglese tradotti in francese (tra cui pagine Informazioni, ChangeLog, Traduzioni, modelli di documento, galleria di media)

## 24.0.2 - 22/11/2026
- Nuova funzione `nsinfoIsPwaApp()`: vera quando la pagina viene visualizzata nell'applicazione installabile del modulo nspwadolibarr (flag `nspwa_app` impostato dal suo script, oppure pagina di apertura dell'applicazione contrassegnata `nspwa=1`); i moduli NS INFO la usano per disattivare le loro funzioni desktop nell'applicazione senza essere disattivati
- Icone Font Awesome 7: spazio tra l'icona e il testo quando è indicata la classe `paddingright` o `pictofixedwidth` (schede delle impostazioni)
- Commenti del codice tradotti in francese

## 24.0.0 - 17/11/2026
- Font Awesome Free 7.3.1 (gratuito) fornito nel framework (`fontawesome/`, licenza inclusa) e utilizzabile da tutti i moduli: classi con prefisso `nsfa` (es. `<i class="nsfa nsfa-solid nsfa-table-list">`), carattere denominato « NS Font Awesome 7 », quindi senza conflitti con il Font Awesome 5.15 di Dolibarr (le sue icone restano invariate). Caricato da `css/nsfa.css.php` solo se il Font Awesome di Dolibarr è più vecchio della 7 (`nsinfoFontAwesomeLoaded()`, `nsinfoDolibarrFontAwesomeVersion()`); `nsinfoFaIcon($nom, $couleur, $style, $classes)` restituisce le classi `nsfa-*`, oppure le classi `fa-*` di Dolibarr quando questo incorpora già la 7. Disattivare e riattivare il modulo per dichiarare il foglio di stile
- Informazioni (di nsinfo e di tutti i moduli NS INFO): riga « Negozio » con il link cliccabile https://store.ns-info.fr, con i colori del negozio (viola #5A2D82), sotto il link alla documentazione Wiki (5 lingue)

## 23.9.11 - 16/11/2026
- README: durata della garanzia permanente (ripresa dal file di importazione della documentazione e da toolsdolistore)
- Documentazione: sezioni valori predefiniti delle impostazioni, backup dei parametri, traduzione automatica e importazione di codice HTML

## 23.9.10 - 15/11/2026
- Libreria (`lib/nsinfo.lib.php`): funzioni generiche per dare a un utente esistente i diritti di cui un modulo ha bisogno: `nsinfoRightId()`, `nsinfoRightsState()` (stato di ogni diritto) e `nsinfoGiveRights()` (aggiunge i diritti mancanti, segnala quelli il cui modulo non è attivato)

## 23.9.9 - 12/11/2026
- Sotto-schede verticali: l'icona ↺ di una sotto-scheda con impostazioni non sul valore predefinito è cliccabile (`nsinfoSectionResetFlag()`, azione `nsinforesetsection` di `nsinfoAction()`): un clic ripristina i valori predefiniti delle impostazioni di quella sotto-scheda; l'elenco delle impostazioni della sotto-scheda viene trasmesso (sezioni che non sono blocchi `titletab`); ripreso da nssubtotal, nsfreeline, nsexportlist, transuserplus e nstranslate

## 23.9.8 - 10/11/2026
- Traduzione automatica (admin/trad_module.php): le sotto-schede « API di traduzione » e « Campi tradotti » sono verticali (elenco a sinistra, contenuto a destra), come le altre impostazioni dei moduli

## 23.9.7 - 10/11/2026
- Impostazioni (enrauto): un campo di tipo data (selDate, calendario di Dolibarr) viene salvato anche quando si sceglie il giorno nel calendario (jQuery UI non invia un evento « change » quando il calendario ha una funzione onSelect: dpChangeDay() viene intercettata); il link « Adesso » del campo data salva anche; l'inserimento da tastiera della data resta salvato al cambio

## 23.9.6 - 10/11/2026
- Traduzione automatica di un testo HTML con un fornitore che traduce solo testo semplice (MyMemory, Lingva): il markup viene conservato (grassetto, elenchi, link, colori), solo i testi tra i tag vengono tradotti, uno alla volta e rimessi al loro posto (nsinfoTradHtmlNodes())

## 23.9.5 - 09/11/2026
- Calendario di periodo / di giorno (rangePicker.js): le date possono anche essere digitate da tastiera in campi in cima al calendario (28/02/2026, 28.2.26, 280226 o 28/02 per l'anno in corso, secondo l'ordine giorno / mese / anno della lingua; anno a due cifre: 20xx fino a 20 anni nel futuro, altrimenti 19xx, quindi 10/05/75 dà 1975); Invio o l'uscita dal campo legge la data, Invio su un periodo completo lo applica, una data non valida viene circondata di rosso; il primo campo è pronto per la digitazione all'apertura (non su telefono)
- Impostazioni diverse dal valore predefinito: un'impostazione di testo, numero, colore o elenco senza valore salvato è al suo valore predefinito (visualizzato e utilizzato): niente più avviso né icona ↺ per essa
- Traduzione automatica: elenco delle lingue del fornitore scelto (nsinfoTradLanguages(): richiesto alla sua API, DeepL, Google, Azure, LibreTranslate, Lingva; conservato per un giorno, ripiego sulle 5 lingue); nsinfoTradTranslate() e ajax/translate.php accettano un codice lingua del fornitore (fr, pt-BR, EN-US…) oltre all'indice da 1 a 5
- Traduzione automatica (ajax/translate.php): quando il modulo nstranslate (Traduzione su richiesta) è attivato, solo gli utenti che hanno il suo diritto « Usare la traduzione su richiesta » possono tradurre (senza questo modulo, comportamento invariato)
- Impostazioni: segnale « impostazioni diverse dal valore predefinito » in ogni pagina di amministrazione: nsinfoIsDefault(), nsinfoDefaultsBySection() e nsinfoDefaultsNotice() (numero di impostazioni modificate + link ↺ « Ripristina tutto al predefinito », azione nsinforesetall di nsinfoAction()); testi nelle 5 lingue
- Backup dei parametri: all'importazione, i parametri del modulo assenti dal file vengono azzerati (costante eliminata, il modulo riprende il suo valore predefinito); le password, chiavi e token vengono conservati se il file è stato creato senza di essi (l'esportazione indica se ne contiene); i marcatori della prima attivazione vengono conservati

## 23.9.4 - 09/11/2026
- nsinfoSetup() (enrauto): il pulsante « Modifica » è nascosto nei moduli con salvataggio automatico; anche il pulsante « Valore predefinito » è nascosto, l'icona ↺ davanti all'impostazione lo sostituisce; il messaggio « Salvato » non viene più visualizzato alla pagina successiva dopo un salvataggio automatico (gli errori restano segnalati)

## 23.9.3 - 09/11/2026
- Schede delle pagine di amministrazione dei moduli (css/nsinfo.css.php): linea in più rimossa sotto le schede e le sotto-schede (il riquadro che segue non ha più bordo superiore); riguarda tutte le pagine a schede ChangeLog / Informazioni dei moduli NS INFO

## 23.9.2 - 07/11/2026
- Traduzione automatica (trad_module.php): impostazioni indipendenti per modulo o comuni a tutti (scelta nella pagina); un modulo può imporre l'una o l'altra con una funzione <module>TradScope() che restituisce 'global' o 'module' (la pagina mostra allora l'ambito senza scelta); l'elenco dei campi con l'icona è sempre proprio del modulo; <module>TradPositionForced() impone la posizione dell'icona (nota visualizzata al posto della scelta); testi nelle 5 lingue
- Backup dei parametri di un modulo: pagina generica admin/config_module.php?namemodule=<module>, sul modello di changelog_module.php e trad_module.php (codice di scheda « configmodule », aggiunto da ogni modulo nel suo AdminPrepareHead); esportazione in un file JSON chiamato <module>_parametres_<société>_<date>.json (formato « nsinfo-module-config ») delle costanti del modulo scelte da un elenco, password / chiavi / token esclusi salvo casella selezionata; importazione tramite trascinamento o testo incollato verso un altro Dolibarr (sono accettate solo le costanti del modulo, token richiesto, file di un altro modulo rifiutato); il dettaglio delle costanti viene mostrato solo se si seleziona « Mostra il dettaglio » (altrimenti riepilogo ed esportazione di tutto tranne i dati sensibili); la scheda si colloca sempre subito prima di « ChangeLog »; testi nelle 5 lingue

## 23.9.1 - 06/11/2026
- nsinfoSetup(): le icone « ripristina predefinito » compaiono e scompaiono subito dopo ogni modifica (interruttore o campo), senza ricaricare la pagina
- nsinfoSetup(): una icona ↺ « ripristina predefinito » davanti a ogni impostazione che dichiara un valore predefinito (chiave « default »), visibile solo se il valore è diverso; il tipo « resetdefault » ripristina i valori predefiniti dichiarati
- nsinfoSetup(): nuovo tipo « resetdefault » (elenco di costanti in « keys », pulsante « Ripristina predefinito » con conferma, elimina le costanti per tornare ai valori predefiniti del modulo; elaborazione in nsinfoAction, token richiesto)

## 23.9.0 - 05/11/2026
- Traduzione automatica condivisa dai moduli NS INFO: libreria lib/autotrad.lib.php (DeepL API Free / Pro, Google Cloud Translation, Microsoft Azure Translator, LibreTranslate, MyMemory, Lingva Translate; funzioni nsinfoTradTranslate(), nsinfoTradActiveProvider(), nsinfoTradLangIndex()) e ajax/translate.php (testo, lingua d'arrivo, HTML o no; lingua di partenza = lingua dell'utente)
- Pagina delle impostazioni admin/trad_module.php?namemodule=<module>, sul modello di changelog_module.php: scelta dell'API in un elenco, impostazioni utili a ciascuna (costanti NSINFO_TRAD_*), condizioni di funzionamento e test; non viene visualizzata nel modulo nsinfo, ogni modulo aggiunge la scheda nel suo AdminPrepareHead (codice di scheda « trad »)
- Traduzione automatica: colore dell'icona regolabile nella pagina di amministrazione (verde per impostazione predefinita, NSINFO_TRAD_COLOR, pulsante per tornare al verde)
- Traduzione automatica: l'icona compare solo sui campi selezionati, in una sotto-scheda « Campi con l'icona » della pagina di amministrazione (l'altra sotto-scheda « API e visualizzazione » mantiene API, ambito, posizione e colore; elenco fornito dal modulo con la funzione <module>TradFields(), costante NSINFO_TRAD_FIELDS, nessun campo di default; funzioni nsinfoTradFields() / nsinfoTradFieldEnabled())
- Importazione di codice HTML tramite trascinamento (lib/htmlimport.lib.php, 5 lingue): nsinfoHtmlDropZone($champ) (zona su un campo HTML, sostituzione dopo conferma), nsinfoHtmlImportDialog() (pulsante e finestra per il rilascio di un file) e nsinfoHtmlToStored() (formato di memorizzazione di un codice HTML inserito come testo), utilizzabili da tutti i moduli
- Traduzione automatica: impostazioni comuni a tutti i moduli (Dolibarr) o propri di un modulo, a scelta nella pagina di amministrazione (opzione « Ambito delle impostazioni », costanti NSINFO_TRAD_SCOPE_<MODULE> e NSINFO_TRAD_<MODULE>_*); un modulo chiamante esegue nsinfoTradContext('<module>') prima di usare la libreria (ajax/translate.php accetta il parametro module)
- Traduzione automatica: il pulsante « Traduci » diventa una semplice icona (fa-language) accanto al campo, presente solo quando un'API è configurata; la sua posizione è regolata nella pagina di amministrazione (a destra del campo, oppure nel campo in alto / in basso a destra: NSINFO_TRAD_POSITION); funzioni nsinfoTradWrapOpen() / nsinfoTradPictoHtml() / nsinfoTradCss() per gli altri moduli
- Traduzione automatica: testi della scheda tradotti nelle 5 lingue (fr, en, de, it, es), link alla creazione dell'account / della chiave API di ciascun servizio (aperti in una nuova scheda)

## 23.8.10 - 04/11/2026
- Impostazioni (nsinfoSetup), tipo « color »: il selettore mostra il valore predefinito ('default') finché non è salvato alcun colore
- Impostazioni (nsinfoSetup), tipo « bool »: opzione 'picto' per mostrare un'icona davanti all'etichetta
- Impaginazione a schede verticali (elenco a sinistra, contenuto a destra): nsinfoVerticalTabsStart() / nsinfoVerticalTabsEnd(), stesso array di schede di dol_get_fiche_head

## 23.8.9 - 04/11/2026
- Impostazioni (nsinfoSetup), tipo « warehouse » a selezione singola: icona di magazzino davanti all'elenco, come nella selezione multipla
- Calendario di periodo: opzione esclusiva (l'ultimo giorno è il giorno del rientro: dal 4 al 6 = 2 giorni, un giorno al minimo) per il numero di giorni visualizzato, usata dal prestito di digipickupreturn

## 23.8.8 - 03/11/2026
- Impostazioni (nsinfoSetup), tipo « warehouse »: selezione singola o multipla (opzione 'multiple' => 1, identificatori separati da virgole, come la categoria multipla), salvata a ogni modifica; l'elenco a discesa singolo viene mostrato senza la freccia a destra, come la selezione multipla, anche sulla prima riga della tabella (la classe è applicata a un contenitore: il modulo della prima riga, annidato in quello della tabella, viene ignorato dal browser); il pulsante « Aggiorna » è stato rimosso (non serviva più) e il pulsante + aggiunge il magazzino creato alla selezione (nuova azione multiadd di nsinfoAction, entità del magazzino verificata)

## 23.8.7 - 02/11/2026
- Correzione (opzione « Badge di stato » NSINFO_CSSSTATUS): i pallini di stato mostrati da soli (modalità icona, per esempio la colonna « Stato » degli oggetti collegati di un ordine o di una fattura) erano nascosti dal foglio di stile (marcatori fa-statutX in display: none); ora appaiono come pallino del colore dello stato, e restano nascosti quando accompagnano un'etichetta o un riferimento (badge portato dall'etichetta)

## 23.8.6 - 30/10/2026
- Schede di amministrazione di tutti i moduli NS INFO (barra che contiene la scheda ChangeLog): stessa presentazione delle sotto-schede (angoli superiori arrotondati, sfondo tenue al passaggio del mouse e sulla scheda attiva in grassetto, linea colorata sotto la scheda attiva), tramite nsinfo.css.php; sotto-schede disponibili per tutti i moduli (classi .nsinfo-subtabs / .nsinfo-subtab, .active)

## 23.8.5 - 30/10/2026
- Novità: selettore dell'ora in stile Android (js/modules/timePicker.js, funzione PHP nsinfoTimePickerLoad(), funzione JavaScript nsinfoTimePicker()): l'ora sul quadrante (anello esterno da 1 a 12, anello interno da 13 a 00), poi i minuti, con mouse o dito (premere, trascinare, rilasciare), pulsanti Adesso / Cancella / Annulla / OK, foglio in fondo allo schermo su mobile, senza libreria; stili in nsinfo.css.php (.nsinfo-clock)
- Calendario: opzione `single: true` di nsinfoRangePicker() per scegliere un solo giorno (un mese, un clic, inizio = fine), per i campi con una sola data

## 23.8.4 - 29/10/2026
- Impostazioni: il tipo text di nsinfoSetup() mostra in anteprima il valore predefinito (`default`, se è un testo) finché non è salvato nulla
- Impostazioni: il tipo sellist di nsinfoSetup() accetta `addurl` (e `addtitle`): pulsante + in fondo all'elenco di selezione per creare un nuovo elemento
- Impostazioni: campo di tipo color di nsinfoSetup() come selettore di colore nativo moderno (al posto del selettore Dolibarr con codice esadecimale), salvato appena si sceglie il colore
- Impostazioni: nsinfoSetup() salva automaticamente tutti i campi di impostazione alla modifica (testo, numero, colore, aree di testo, elenchi, date), senza ricaricare la pagina (alla modifica del campo come al clic su Aggiorna o al tasto Invio), con un segno di spunta verde alla fine del campo modificato una volta salvato (visibile per 1 secondo) (croce rossa in caso di errore), per tutti i moduli

## 23.8.3 - 29/10/2026
- Sicurezza: nsinfoAction() richiede il token di sicurezza per le azioni GET che modificano una costante (attiva / disattiva, set_*, del_*, reset, settxt…); i link degli interruttori delle impostazioni (scheda, campi visibile / obbligatorio) ora portano il token; un link senza token (moduli che non ne hanno ancora) resta accettato solo se proviene da una pagina dello stesso sito (intestazione Referer); l'azione listsel resta accettata senza token (ritorno dalla creazione di una scheda tramite il pulsante « + »)

## 23.8.2 - 27/10/2026
- Novità: calendario di intervallo tra due date (js/modules/rangePicker.js, funzione PHP nsinfoRangePickerLoad(), funzione JavaScript nsinfoRangePicker()): selezione con mouse o dito trascinando da un giorno all'altro (l'intervallo fornisce le date di inizio e fine) oppure un clic sul primo giorno e un clic sull'ultimo, due mesi affiancati, giorni non lavorativi in grigio, numero di giorni, foglio in fondo allo schermo su mobile, senza libreria; stili in nsinfo.css.php (.nsinfo-cal, .nsinfo-period-chip)

## 23.8.1 - 26/10/2026
- Impostazioni, tipo warehouse: il magazzino creato con il pulsante « + » torna selezionato e salvato nelle impostazioni (ritorno dalla scheda magazzino con l'azione listsel)

## 23.8.0 - 24/10/2026
- Novità: cartella backport/ per i moduli NS INFO costruiti con il ModuleBuilder di Dolibarr 23: funzioni getDolDefaultContextPage(), dolBuildUrl() e getCallerInfoString() riprese da Dolibarr 23.0.4, caricate solo se Dolibarr è anteriore alla 23; da includere nel modulo con dol_include_once('/nsinfo/backport/backport.inc.php') (compatibilità di questi moduli a partire da Dolibarr 20)
- Menu riducibile: nsinfoMenuMinimize($mainmenu, 0, …) calcola da sé la posizione della voce « Riduci il menu » (nuova funzione nsinfoMenuMinimizePosition()): dopo le voci del modulo, stabile da un'attivazione all'altra e senza collisioni con la voce di un altro modulo (Saturne…); corregge « Menu entry (all,2012,) already exists » all'attivazione; una posizione indicata dal modulo resta utilizzata

## 23.7.2 - 22/10/2026
- Impostazioni, tipo link: opzione 'row' => 1 per mostrare il link in una riga della tabella (etichetta con suggerimento 'Tooltip', testo 'linklabel', icona 'picto', 'col', 'sametab' per aprire nella stessa scheda); senza 'row', visualizzazione invariata
- Impostazioni, tipo seltags (categoria): valore salvato (azioni listsel, oppure multilistsel con 'multiple' => 1) e preselezionato, elenco semplice per impostazione predefinita, pulsante « + » per creare una categoria del tipo ('typtag') e poi tornare alle impostazioni (diritto di creare categorie)

## 23.7.1 - 22/10/2026
- Impostazioni: titoli di colonna « Parametro » / « Valore » in grassetto (css/nsinfo.css.php)
- Impostazioni: nuova classe « nssep » per il tipo sep ('class' => 'nssep'): separatore ben visibile, linea viola sopra, sfondo leggero, testo viola in grassetto
- Correzione: impostazioni, tag </td> in più sui tipi bool, bool3 e rec (HTML della tabella)

## 23.7.0 - 11/10/2026
- Novità: zona di rilascio file nsinfoDropZone() (lib/nsinfo.lib.php, js/modules/dropZone.js): trascinamento o clic, invio immediato tramite modulo; etichette nelle 5 lingue
- Nuova impostazione « Menu ridotto: mostrare le voci dei menu a discesa »: nel menu ridotto le icone delle voci dei gruppi restano visibili (disattivata: solo le voci principali)
- Menu ridotto alle sole icone: voci di uguale larghezza, centrate nel menu, icona al centro (css/nsinfo.css.php)
- Novità: gruppi di menu a discesa, funzioni nsinfoMenuGroupParent() e nsinfoMenuGroupChild() (lib/nsinfo.lib.php) da aggiungere al « prefix » delle voci del menu di sinistra: le voci di un gruppo sono ordinate, con i loro sottomenu, sotto la voce padre, che riceve una freccia per aprire / chiudere con i propri sottomenu (una voce padre da sola rende i suoi sottomenu a discesa; opzione per mostrare il gruppo sotto il blocco della voce padre invece che al suo interno); scelta memorizzata nel browser, aperto d'ufficio su una pagina del gruppo; nascosto quando il menu è ridotto alle sole icone, restano solo le voci principali (js/modules/menu.js, css/nsinfo.css.php)

## 23.6.0 - 11/10/2026
- Novità: funzione nsinfoMenuMinimize() (lib/nsinfo.lib.php) e script js/modules/menu.js: voce di menu « Riduci il menu » per i moduli, che riduce il menu di sinistra alle sole icone o lo ripristina, scelta memorizzata nel browser (stessa tecnica del modulo Saturne); etichette nelle 5 lingue; riattivare il modulo per caricare lo script; in modalità ridotta, i sottomenu (senza icona) e i separatori sono nascosti e i blocchi ristretti, senza spaziatura verticale

## 23.5.1 - 11/10/2026
- Correzione: impostazioni, tag di fine riga della tabella stampato due volte (tipi sep, tabdeb, tabdeb2) o senza riga aperta (tabfin, hidden, titletab, titletabdesc, link)
- Correzione: impostazioni, tipi selectsocid e seluser, opzioni typecompany e showempty ignorate (variabile $desk al posto di $desc)
- Lingua francese: intestazione di licenza del file object.lang; « statut » al posto di « status »

## 23.5.0 - 10/10/2026
- Novità: traduzioni tedesca, italiana e spagnola; traduzione inglese completata (file object.lang, testi del modulo e della pagina Informazioni al posto dei testi di esempio); titolo della home del modulo (NsinfoArea) tradotto
- Correzione: impostazioni, tipo boolall (« Attiva tutto / disattiva tutto »), tag di fine riga della tabella stampato due volte

## 23.4.0 - 04/10/2026
- Nuovo logo del modulo (sfera NS INFO + pezzi del puzzle), anche davanti alle schede Impostazioni, ChangeLog e Informazioni

## 23.3.1 - 01/10/2026
- Impostazioni: opzione « Attiva tutto / disattiva tutto » per un gruppo di interruttori (tipo boolall)

## 23.3.0 - 28/09/2026
- Selettore di tag

## 23.2.3 - 25/08/2026
- fetch_extrafield()

## 23.2.2 - 25/08/2026
- Correzione PHP8

## 23.2.1 - 03/08/2026
- Forzare il CSS per gli stati

## 23.2.0 - 03/08/2026
- Modifica URL Ticket

## 23.1.2 - 30/07/2026
- Correzione aggiunta di file nella zona documento (correzione css)

## 23.1.1 - 21/07/2026
- Correzione Warning PHP 8

## 23.1.0 - 12/07/2026
- Aggiunta gestione importazione immagini

## 23.0.3 - 09/07/2026
-  Fix #20: warning di setup.lib.php se picto non è definito

## 23.0.2 - 09/06/2026
- Aggiunta del tipo textarea2

## 23.0.1 - 14/05/2026
- Correzione in relazione al modulo BomPdf

## 23.0.0 - 07/05/2026
- Php8: correzione SelectDate

## 22.0.2 - 17/04/2026
- Aggiunta di 'picto' su 'titletab'

## 22.0.0 - 28/03/2026
- Allineamento delle versioni Numerazione NSINFO
- Opzione: sep con fusione di colonne (argomento col = numero di colonne, title = Titolo, class = 'center')

## 4.2.0 - 04/03/2026
- Correzione PHP 8

## 4.1.3 - 06/02/2026
- Regolazione delle tabelle Colonne 1, 2 e 3
  - ('type' => 'tabdeb', 'td1'=>70, 'td2'=>15, 'td3'=>15)

## 4.1.2 - 03/02/2026
- Aggiunta di un'opzione di a capo nelle configurazioni type=>sep

## 4.1.1 - 02/01/2026
- Aggiunta di una visualizzazione dell'unità nelle dimensioni di impostazione ('unit'=>'px')

## 4.1.0 - 21/12/2025
- Aggiunta di un valore hidden per le tabelle dei parametri

## 4.0.9 - 18/12/2025
- Aggiunta di un'opzione di selezione multipla in un elenco

## 4.0.8 - 16/12/2025
- Opzione data nelle impostazioni

## 4.0.7 - 09/12/2025
- Aggiunta di una traduzione

## 4.0.6 - 25/11/2025
- Aggiunta di un campo data nelle impostazioni

## 4.0.5 - 05/08/2025
- Aggiunta del numero di versione del Framework nella dichiarazione di incidente degli altri moduli
- Aggiunta del numero di versione del Framework nella pagina "Informazioni" degli altri moduli

## 4.0.4 - 25/06/2025
- Correzione Bool3 (Token)

## 4.0.3 - 24/06/2025
- Aggiunta di un tipo bool (bool3) che permette di commutare un'informazione

## 4.0.2 - 15/06/2025
- Integrazione con GitHub

## 4.0.1 - 23/05/2025
- Verifica versione Dolibarr per la funzione isModEnabled

## 4.0.0 - 15/05/2025
- Creazione di impostazioni
- Opzioni:
  - Mostrare la versione del modulo visibile (se possibile)
  - Disattivare la ricerca della versione dei moduli

- Aggiunta di una funzionalità che permette al modulo GMAO di accedere alla parte di amministrazione con un diritto particolare

## 3.0.1 - 23/04/2025
- Aggiunta di un campo textarea per le impostazioni

## 3.0.0 - 06/04/2025
- Aggiornamento delle info SARL
- Modifica dell'icona del ChangeLog
- Modifica della parte Supporto
- Modifica della pagina Informazioni (pagina comune dei moduli)

## 2.1.1
- Aggiunta della retrofunzionalità

## 2.1.0
- Aggiornamento PHP 8

## 2.0.15
- Correzione Informazioni per Factory

## 2.0.14
- Personalizzazione di ChangeLog e Informazioni in base al modulo

## 2.0.13
- Correzione Php8.2

## 2.0.12
- Menu che permette di attivare o disattivare dei campi

## 2.0.11
- Aggiunta del pulsante modifica con azione specifica ('type' => 'rec', 'btupdate'=>'btupdate')

## 2.0.10
- Aggiunta di una funzione a livello di amministrazione

## 2.0.9
- Integrazione delle specificità dei moduli

## 2.0.8
- Correzione CSS

## 2.0.7
- Modifica della scheda Informazioni

## 2.0.6
- Impostazione supplementare per la selezione di prodotto

## 2.0.5
- Impostazione magazzino

## 2.0.4
- Aggiunta di una funzione di gestione delle e-mail

## 2.0.3
-Aggiunta delle funzioni dumpn, vardtest e var2d per le variabili di debug NSINFODEBBUG = 1
dol_include_once('/nsinfo/lib/phpversif.lib.php');

## 2.0.2
- Aggiunta di una funzione di partecipazione alle Informazioni "NSINFOAboutDesc5"

## 2.0.1
- Aggiunta di un elenco "selliststring" trattato come stringa

## 2.0.0
- Aggiornamento per Php8

## 1.1.10
- Aggiunta di un filtro complementare sull'elenco dei prodotti

## 1.1.9
- Aggiunta di un campo password
- Modifica del link verso le documentazioni

## 1.1.8
- Aggiunta dell'elenco dei progetti

## 1.1.7
- Eliminazione delle chiamate $conf->global

## 1.1.6
- Aggiunta di una selezione di prodotto

## 1.1.5
- Correzione della selezione tramite elenco

## 1.1.4
- Correzione warning PHP 8

## 1.1.3
- Integrazione CSS

## 1.1.2
- Aggiunta di una selezione di società

## 1.1.1
- Aggiunta di una selezione di utente

## 1.1.0
- PHP8

## 1.0.14
- Aggiunta della selezione di un magazzino

## 1.0.13
- Aggiunta di una funzione di richiamo alle costanti

## 1.0.12
- Aggiunta di un link nelle Impostazioni
- Funzione di gestione dei colori (setColorTxtDpp, setColorDrawDpp)

## 1.0.11
- Permette di inserire HTML nelle traduzioni delle opzioni

## 1.0.9
- Correzione CSRF Opzione ON/OFF

## 1.0.8
- Aggiunta dell'accesso agli incidenti dalla pagina "Informazioni"

## 1.0.7
- Aggiunta del monitoraggio della versione legata a Dolistore
- Aggiunta ChangeLog

## 1.0.6
- Aggiunta di campi di tipo DolEditor

## 1.0.3
- Aggiunta di una funzione di gestione delle liste

## 1.0.2
- Libreria di formattazione delle impostazioni del modulo

## 1.0.0
- Versione iniziale
