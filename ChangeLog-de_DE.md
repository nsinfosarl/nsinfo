# CHANGELOG NSINFO FOR [DOLIBARR ERP CRM](https://www.dolibarr.org)

## 24.1.5 - 27/12/2026
- Massenaktionen, Standard der NS INFO-Module: Leiste `nsinfoMassBar()` schwebend am unteren Bildschirmrand, sobald eine Zeile angekreuzt ist (Anzahl, Menü, Auswahl und Bestätigung, „Alle abwählen“); Kästchen „Alle auswählen“ je Tabelle `nsinfoMassAll()`

## 24.1.4 - 27/12/2026
- Register Über: Link zum NSINFO-Shop (store.ns-info.fr) neben dem Dolistore

## 24.1.3 - 24/12/2026
- Leistung: Die CSS-Dateien des Frameworks blockieren die Sitzung nicht mehr und bleiben im Browser-Cache. Drücken Sie nach der Aktualisierung einmal Strg+F5.
- Mehrsprachige ChangeLog-Seite der Module: Die Datei ChangeLog-<langue>.md des Moduls (z. B. ChangeLog-de_DE.md) wird in der Sprache des Benutzers angezeigt, andernfalls ChangeLog.md
- ChangeLog und Vorstellung von nsinfo ins Englische, Deutsche, Spanische und Italienische übersetzt
- Sicherheit: Der Rücklink der Seiten ChangeLog, Über und Übersetzung akzeptiert nur noch interne Adressen
- Sicherung der Einstellungen: Die modulspezifischen Daten (Tabellen) werden auch in die JSON-Datei aufgenommen, wenn das Modul <module>CfgExportData() und <module>CfgImportData() bereitstellt (Kontrollkästchen „Moduldaten einschließen“ standardmäßig angekreuzt, mit der Anzahl der Datensätze; der gesamte Import wird abgebrochen, wenn die Daten nicht gespeichert werden können)

## 24.1.1 - 11/12/2026
- Einstellungen, Typ „shortcut“: Die Meldung zur Ablehnung einer Tastenkombination zeigt wieder die eingegebene Kombination an (%s bleibt in den an den Browser übergebenen Texten erhalten)
- js/shortcut.js: Copyright-Kopfzeile ergänzt

## 24.1.0 - 08/12/2026
- Einstellungen: neuer Typ „shortcut“ (Tastenkürzel): Erfassung der Kombination, Ablehnung der Kombinationen, die vom Browser, vom System oder von Dolibarr verwendet werden (Zugriffstasten), Schaltfläche „Vorschlagen“, die eine freie Kombination speichert; js/shortcut.js (window.nsinfoShortcut.combo / match / refusal) von den Modulen wiederverwendbar; eine laufende Erfassung wird durch einen erneuten Klick, durch „Vorschlagen“, durch einen Klick außerhalb der Einstellung oder durch Esc abgebrochen
- ChangeLog- und Über-Seiten der Module: Der Modulbeschreiber wird unabhängig von der Groß- und Kleinschreibung seines Dateinamens gefunden (z. B. modProjectPro.class.php)
- ChangeLog- und Über-Seiten der Module: Konstanten werden über getDolGlobalString() / getDolGlobalInt() gelesen und das Recht der GMAO über hasRight() geprüft (kein direkter Zugriff mehr auf $conf->global oder $user->rights)
- Einstellungen > Module (verfügbare Module/Anwendungen): Logo des Frameworks rechts neben der Filterleiste, Schnellzugriff auf die Einstellungen von NSINFO - Framework (Hook adminmodules)
- Einstellungen: zwei Optionen für E-Mails, „Die im Text eingefügten Bilder an die Nachricht anhängen“ (Signaturen mit eingefügtem Logo: kein rotes Kästchen mit Kreuz mehr in Outlook) und „Die Bilder aus den Medien an die Nachricht anhängen“; sie aktivieren die Dolibarr-Konstanten MAIN_MAIL_ADD_INLINE_IMAGES_IF_DATA und MAIN_MAIL_ADD_INLINE_IMAGES_IF_IN_MEDIAS
- Code: Kommentare ins Französische übersetzt, Kopfzeile von css/nsinfostatus.css.php korrigiert

## 24.0.12 - 04/12/2026
- Seite Über des Moduls GMAO: Der Hinweis „Mit freundlicher Unterstützung von Régis Pailhes (ADEO EXPO)“ wird bei älteren GMAO-Versionen wieder angezeigt (von NSINFO in den fünf Sprachen bereitgestellter Text)
- Ladezeit: Die Version von Font Awesome in Dolibarr wird pro Seite nur einmal gelesen (nsinfoDolibarrFontAwesomeVersion, für jedes Piktogramm von nsinfoFaIcon aufgerufen), statt bei jedem Piktogramm den Themenordner zu lesen
- Code und Sprachdateien: Kommentare ins Französische übersetzt

## 24.0.10 - 01/12/2026
- NSINFO-Module (Registerkarte „Aktivierte Module“): Ein Klick auf den Namen des Moduls oder auf die neue Spalte „Einstellungen“ öffnet die Einstellungsseite des Moduls in einer neuen Registerkarte
- Sprachen: Die Meldung „Einstellung(en) auf null zurückgesetzt“ der Sicherung der Einstellungen ins Deutsche, Spanische und Italienische übersetzt (Schlüssel NsinfoCfgReset)
- Code und Sprachdateien: Kommentare ins Französische übersetzt, Dateikopfzeilen korrigiert (Dateiname und Modul)

## 24.0.7 - 25/11/2026
- Code: Kommentare ins Französische übersetzt

## 24.0.6 - 24/11/2026
- Neue Registerkarte „NS INFO-Module“ in den Einstellungen von nsinfo: Liste der installierten NS INFO-Module (Piktogramm, Name, Ordner, Version, Status), Aktivierung / Deaktivierung jedes Moduls, Neuladen eines Moduls oder aller aktiven Module mit einem Klick (deaktivieren und wieder aktivieren, Einstellungen bleiben erhalten; „Aktive Module neu laden“: deaktivierte Module werden nicht angerührt), in zwei vertikalen Unterregisterkarten: aktivierte Module und deaktivierte Module (ein aktiviertes oder deaktiviertes Modul wechselt in die jeweils andere Unterregisterkarte), Aktivierung der deaktivierten Module mit einem Klick
- NS INFO-Module: Datum der letzten Installation (Aktivierung, über diese Registerkarte oder über die Modulliste von Dolibarr), der letzten Aktualisierung (festgestellter Versionswechsel) und der letzten Reaktivierung (Neuladen) jedes Moduls, gespeichert in der neuen Tabelle llx_nsinfo_modhistory (ModuleBuilder-Objekt Modhistory); Listen im Format der Dolibarr-Listen: Suchzeile (Name, Ordner oder Beschreibung; Version), sortierbare Spalten (Modul, Version, Datumsangaben), Ordner und Beschreibung unter dem Modulnamen
- Administration: farbige Font-Awesome-7-Piktogramme (Registerkarten Einstellungen / ChangeLog / Über nsinfo, Unterregisterkarten der Übersetzung und der Sicherung der Einstellungen, Piktogramm ↺ zum Zurücksetzen aller Module auf den Standard, Links der Übersetzungsdienste) statt der grauen Piktogramme oder der Font Awesome von Dolibarr
- Logo des Moduls: Abzeichen in Rot (roter Kreis, Puzzleteile unverändert) statt Violett
- Modulname in der Modulliste: „NSINFO - Framework“ (statt „Nsinfo“), in allen fünf Sprachen
- Kommentare des Codes ins Französische übersetzt (Zeitraumauswahl, Medien, ODT-Vorlage)

## 24.0.5 - 24/11/2026
- Neue Funktion `nsinfoCanSetup($module)`: Zugriff auf die Einstellungen eines Moduls für einen Administrator oder einen Benutzer mit dem Recht `setup` / `write` des Moduls; die gemeinsamen Registerkarten ChangeLog, Über und Sicherung der Einstellungen nutzen sie (die automatische Übersetzung bleibt Administratoren vorbehalten, da sie die API-Schlüssel betrifft, die alle Module gemeinsam nutzen); der Modulname wird in ChangeLog und Über vor dem Einbinden seiner Dateien gefiltert (ein Modul kann so seine Einstellungen öffnen, ohne die Administratorrechte von Dolibarr zu besitzen)
- Noch englische Kommentare des Codes ins Französische übersetzt (u. a. Seiten Über, ChangeLog, Übersetzung, Dokumentvorlagen, Mediengalerie)

## 24.0.2 - 22/11/2026
- Neue Funktion `nsinfoIsPwaApp()`: wahr, wenn die Seite in der installierbaren Anwendung des Moduls nspwadolibarr angezeigt wird (Kennzeichen `nspwa_app`, gesetzt durch dessen Skript, oder Startseite der Anwendung mit `nspwa=1`); die NS INFO-Module nutzen sie, um ihre Desktop-Funktionen in der Anwendung abzuschalten, ohne deaktiviert zu werden
- Font-Awesome-7-Piktogramme: Abstand zwischen Piktogramm und Text, wenn die Klasse `paddingright` oder `pictofixedwidth` angegeben ist (Registerkarten der Einstellungen)
- Kommentare des Codes ins Französische übersetzt

## 24.0.0 - 17/11/2026
- Font Awesome Free 7.3.1 (kostenlos) im Framework enthalten (`fontawesome/`, Lizenz inbegriffen) und von allen Modulen nutzbar: Klassen mit dem Präfix `nsfa` (z. B. `<i class="nsfa nsfa-solid nsfa-table-list">`), Schriftart mit dem Namen „NS Font Awesome 7“, daher ohne Konflikt mit dem Font Awesome 5.15 von Dolibarr (dessen Symbole bleiben unverändert). Wird von `css/nsfa.css.php` nur geladen, wenn das Font Awesome von Dolibarr älter als Version 7 ist (`nsinfoFontAwesomeLoaded()`, `nsinfoDolibarrFontAwesomeVersion()`); `nsinfoFaIcon($nom, $couleur, $style, $classes)` gibt die Klassen `nsfa-*` zurück, bzw. die Klassen `fa-*` von Dolibarr, wenn dieses bereits Version 7 enthält. Das Modul deaktivieren und wieder aktivieren, damit das Stylesheet deklariert wird
- Über (von nsinfo und allen NS INFO-Modulen): Zeile „Shop“ mit dem anklickbaren Link https://store.ns-info.fr in den Farben des Shops (Violett #5A2D82), unter dem Link zur Wiki-Dokumentation (5 Sprachen)

## 23.9.11 - 16/11/2026
- README: Garantiedauer dauerhaft (übernommen von der Importdatei der Dokumentation und von toolsdolistore)
- Dokumentation: Abschnitte zu Standardwerten der Einstellungen, zur Sicherung der Einstellungen, zur automatischen Übersetzung und zum Import von HTML-Code

## 23.9.10 - 15/11/2026
- Bibliothek (`lib/nsinfo.lib.php`): allgemeine Funktionen, um einem vorhandenen Benutzer die Rechte zu geben, die ein Modul benötigt: `nsinfoRightId()`, `nsinfoRightsState()` (Status jedes Rechts) und `nsinfoGiveRights()` (ergänzt fehlende Rechte, meldet solche, deren Modul nicht aktiviert ist)

## 23.9.9 - 12/11/2026
- Vertikale Unterregisterkarten: Das Piktogramm ↺ einer Unterregisterkarte, deren Einstellungen nicht auf dem Standardwert stehen, ist anklickbar (`nsinfoSectionResetFlag()`, Aktion `nsinforesetsection` von `nsinfoAction()`): ein Klick setzt die Einstellungen dieser Unterregisterkarte auf den Standardwert zurück; die Liste der Einstellungen der Unterregisterkarte wird übergeben (Abschnitte, die keine `titletab`-Blöcke sind); übernommen von nssubtotal, nsfreeline, nsexportlist, transuserplus und nstranslate

## 23.9.8 - 10/11/2026
- Automatische Übersetzung (admin/trad_module.php): die Unterregisterkarten „Übersetzungs-API“ und „Übersetzte Felder“ sind vertikal (Liste links, Inhalt rechts), wie die anderen Einstellungen der Module

## 23.9.7 - 10/11/2026
- Einstellungen (enrauto): Ein Feld vom Typ Datum (selDate, Kalender von Dolibarr) wird auch gespeichert, wenn der Tag im Kalender gewählt wird (jQuery UI sendet kein Ereignis „change“, wenn der Kalender eine Funktion onSelect hat: dpChangeDay() wird abgefangen); der Link „Jetzt“ des Datumsfelds speichert ebenfalls; die Eingabe des Datums per Tastatur wird beim Wechsel weiterhin gespeichert

## 23.9.6 - 10/11/2026
- Automatische Übersetzung eines HTML-Textes mit einem Anbieter, der nur einfachen Text übersetzt (MyMemory, Lingva): das Markup bleibt erhalten (fett, Listen, Links, Farben), nur die Texte zwischen den Tags werden einzeln übersetzt und an ihre Stelle zurückgesetzt (nsinfoTradHtmlNodes())

## 23.9.5 - 09/11/2026
- Kalender für Zeitraum / Tag (rangePicker.js): Die Daten können auch per Tastatur in Felder oben im Kalender eingegeben werden (28/02/2026, 28.2.26, 280226 oder 28/02 für das laufende Jahr, je nach der Reihenfolge Tag / Monat / Jahr der Sprache; zweistellige Jahre: 20xx bis 20 Jahre in der Zukunft, sonst 19xx, also ergibt 10/05/75 das Jahr 1975); Eingabetaste oder Verlassen des Feldes liest das Datum, die Eingabetaste bei einem vollständigen Zeitraum übernimmt ihn, ein ungültiges Datum wird rot umrandet; das erste Feld ist beim Öffnen zur Eingabe bereit (nicht auf dem Handy)
- Einstellungen, die vom Standardwert abweichen: Ein Text-, Zahl-, Farb- oder Listenfeld ohne gespeicherten Wert hat seinen Standardwert (angezeigt und verwendet): keine Warnung und kein Piktogramm ↺ mehr dafür
- Automatische Übersetzung: Liste der Sprachen des gewählten Anbieters (nsinfoTradLanguages(): von dessen API abgefragt, DeepL, Google, Azure, LibreTranslate, Lingva; einen Tag lang gespeichert, Rückfall auf die 5 Sprachen); nsinfoTradTranslate() und ajax/translate.php akzeptieren einen Sprachcode des Anbieters (fr, pt-BR, EN-US …) zusätzlich zum Index 1 bis 5
- Automatische Übersetzung (ajax/translate.php): Ist das Modul nstranslate (Übersetzung auf Abruf) aktiviert, können nur Benutzer mit dessen Recht „Übersetzung auf Abruf verwenden“ übersetzen (ohne dieses Modul bleibt das Verhalten unverändert)
- Einstellungen: Hinweis „von der Standardeinstellung abweichende Einstellungen“ auf jeder Administrationsseite: nsinfoIsDefault(), nsinfoDefaultsBySection() und nsinfoDefaultsNotice() (Anzahl der geänderten Einstellungen + Link ↺ „Alles auf Standard zurücksetzen“, Aktion nsinforesetall von nsinfoAction()); Texte in den 5 Sprachen
- Sicherung der Einstellungen: Beim Import werden die Einstellungen des Moduls, die in der Datei fehlen, auf null zurückgesetzt (Konstante gelöscht, das Modul verwendet wieder seinen Standardwert); Passwörter, Schlüssel und Token bleiben erhalten, wenn die Datei ohne sie erstellt wurde (der Export zeigt an, ob sie enthalten sind); die Markierungen der Erstaktivierung bleiben erhalten

## 23.9.4 - 09/11/2026
- nsinfoSetup() (enrauto): Die Schaltfläche „Bearbeiten“ ist in den Formularen mit automatischer Speicherung ausgeblendet; die Schaltfläche „Standardwert“ ist ebenfalls ausgeblendet, das Piktogramm ↺ vor der Einstellung ersetzt sie; die Meldung „Gespeichert“ wird nach einer automatischen Speicherung nicht mehr auf der Folgeseite angezeigt (Fehler werden weiterhin gemeldet)

## 23.9.3 - 09/11/2026
- Registerkarten der Administrationsseiten der Module (css/nsinfo.css.php): überflüssige Linie unter den Registerkarten und Unterregisterkarten entfernt (der folgende Rahmen hat keinen oberen Rand mehr); betrifft alle Seiten mit den Registerkarten ChangeLog / Über der NS INFO-Module

## 23.9.2 - 07/11/2026
- Automatische Übersetzung (trad_module.php): Einstellungen je Modul unabhängig oder für alle gemeinsam (Auswahl auf der Seite); ein Modul kann mit der Funktion <module>TradScope(), die 'global' oder 'module' zurückgibt, eine der beiden Varianten vorgeben (die Seite zeigt dann den Geltungsbereich ohne Auswahl an); die Liste der Felder mit dem Symbol gehört immer dem Modul selbst; <module>TradPositionForced() legt die Position des Symbols fest (Hinweis anstelle der Auswahl angezeigt); Texte in den 5 Sprachen
- Sicherung der Einstellungen eines Moduls: generische Seite admin/config_module.php?namemodule=<module>, nach dem Prinzip von changelog_module.php und trad_module.php (Registerkartencode „configmodule“, von jedem Modul in seinem AdminPrepareHead ergänzt); Export in eine JSON-Datei namens <module>_parametres_<société>_<date>.json (Format „nsinfo-module-config“) der ausgewählten Konstanten des Moduls aus einer Liste, Passwörter / Schlüssel / Token ausgeschlossen, außer das Kästchen ist angekreuzt; Import per Drag & Drop oder eingefügtem Text in eine andere Dolibarr-Installation (nur Konstanten des Moduls werden akzeptiert, Token erforderlich, Datei eines anderen Moduls wird abgelehnt); die Details der Konstanten werden nur angezeigt, wenn „Details der Einstellungen anzeigen“ angekreuzt ist (sonst Zusammenfassung und Export von allem außer sensiblen Daten); die Registerkarte steht immer direkt vor „ChangeLog“; Texte in den 5 Sprachen

## 23.9.1 - 06/11/2026
- nsinfoSetup(): Die Piktogramme „Auf Standard zurücksetzen“ erscheinen und verschwinden nach jeder Änderung (Schalter oder Feld) sofort, ohne die Seite neu zu laden
- nsinfoSetup(): ein Piktogramm ↺ „Auf Standard zurücksetzen“ vor jeder Einstellung, die einen Standardwert deklariert (Schlüssel „default“), nur sichtbar, wenn der Wert abweicht; der Typ „resetdefault“ setzt die deklarierten Standardwerte zurück
- nsinfoSetup(): neuer Typ „resetdefault“ (Liste der Konstanten in „keys“, Schaltfläche „Auf Standard zurücksetzen“ mit Bestätigung, löscht die Konstanten, damit das Modul wieder seine Standardwerte verwendet; Verarbeitung in nsinfoAction, Token erforderlich)

## 23.9.0 - 05/11/2026
- Von den NS INFO-Modulen gemeinsam genutzte automatische Übersetzung: Bibliothek lib/autotrad.lib.php (DeepL API Free / Pro, Google Cloud Translation, Microsoft Azure Translator, LibreTranslate, MyMemory, Lingva Translate; Funktionen nsinfoTradTranslate(), nsinfoTradActiveProvider(), nsinfoTradLangIndex()) und ajax/translate.php (Text, Zielsprache, HTML oder nicht; Ausgangssprache = Sprache des Benutzers)
- Einstellungsseite admin/trad_module.php?namemodule=<module>, nach dem Prinzip von changelog_module.php: Auswahl der API aus einer Liste, für jede API nützliche Einstellungen (Konstanten NSINFO_TRAD_*), Voraussetzungen und Test; sie wird im Modul nsinfo nicht angezeigt, jedes Modul ergänzt die Registerkarte in seinem AdminPrepareHead (Registerkartencode „trad“)
- Automatische Übersetzung: Farbe des Symbols auf der Admin-Seite einstellbar (standardmäßig Grün, NSINFO_TRAD_COLOR, Schaltfläche, um wieder Grün einzustellen)
- Automatische Übersetzung: Das Symbol erscheint nur bei den angekreuzten Feldern, in der Unterregisterkarte „Felder mit dem Symbol“ der Admin-Seite (die andere Unterregisterkarte „API und Anzeige“ behält API, Geltungsbereich, Position und Farbe; Liste vom Modul mit der Funktion <module>TradFields() bereitgestellt, Konstante NSINFO_TRAD_FIELDS, standardmäßig kein Feld; Funktionen nsinfoTradFields() / nsinfoTradFieldEnabled())
- Import von HTML-Code per Drag & Drop (lib/htmlimport.lib.php, 5 Sprachen): nsinfoHtmlDropZone($champ) (Zone auf einem HTML-Feld, Ersetzung nach Bestätigung), nsinfoHtmlImportDialog() (Schaltfläche und Fenster zum Ablegen einer Datei) und nsinfoHtmlToStored() (Speicherformat eines als Text eingegebenen HTML-Codes), von allen Modulen nutzbar
- Automatische Übersetzung: Einstellungen, die allen Modulen (Dolibarr) gemeinsam sind, oder eigene Einstellungen je Modul, wählbar auf der Admin-Seite (Option „Geltungsbereich der Einstellungen“, Konstanten NSINFO_TRAD_SCOPE_<MODULE> und NSINFO_TRAD_<MODULE>_*); ein aufrufendes Modul ruft nsinfoTradContext('<module>') auf, bevor es die Bibliothek verwendet (ajax/translate.php akzeptiert den Parameter module)
- Automatische Übersetzung: Die Schaltfläche „Übersetzen“ wird zu einem einfachen Piktogramm (fa-language) neben dem Feld, das nur erscheint, wenn eine API eingerichtet ist; seine Position wird auf der Admin-Seite eingestellt (rechts neben dem Feld oder im Feld oben / unten rechts: NSINFO_TRAD_POSITION); Funktionen nsinfoTradWrapOpen() / nsinfoTradPictoHtml() / nsinfoTradCss() für die anderen Module
- Automatische Übersetzung: Texte der Registerkarte in den 5 Sprachen (fr, en, de, it, es), Links zur Kontoerstellung bzw. zum API-Schlüssel jedes Dienstes (öffnen sich in einer neuen Registerkarte)

## 23.8.10 - 04/11/2026
- Einstellungen (nsinfoSetup), Typ „color“: Die Farbauswahl zeigt den Standardwert ('default'), solange keine Farbe gespeichert ist
- Einstellungen (nsinfoSetup), Typ „bool“: Option 'picto', um vor der Bezeichnung ein Piktogramm anzuzeigen
- Layout mit vertikalen Registerkarten (Liste links, Inhalt rechts): nsinfoVerticalTabsStart() / nsinfoVerticalTabsEnd(), gleiches Registerkartenarray wie dol_get_fiche_head

## 23.8.9 - 04/11/2026
- Einstellungen (nsinfoSetup), Typ „warehouse“ bei Einfachauswahl: Lagerpiktogramm vor der Liste, wie bei Mehrfachauswahl
- Zeitraumkalender: exklusive Option für die angezeigte Anzahl Tage (der letzte Tag ist der Rückgabetag: vom 4. bis 6. = 2 Tage, mindestens ein Tag), verwendet vom Verleih von digipickupreturn

## 23.8.8 - 03/11/2026
- Einstellungen (nsinfoSetup), Typ „warehouse“: Einfach- oder Mehrfachauswahl (Option 'multiple' => 1, durch Kommas getrennte IDs wie bei der Mehrfachkategorie), wird bei jeder Änderung gespeichert; die einfache Auswahlliste wird ohne rechten Pfeil angezeigt wie die Mehrfachauswahl, auch in der ersten Zeile der Tabelle (die Klasse sitzt auf einem Container: das Formular der ersten Zeile, verschachtelt im Formular der Tabelle, wird vom Browser ignoriert); die Schaltfläche „Aktualisieren“ wurde entfernt (sie wurde nicht mehr benötigt), und die Schaltfläche + fügt das neu erstellte Lager der Auswahl hinzu (neue Aktion multiadd von nsinfoAction, Lager der Entität geprüft)

## 23.8.7 - 02/11/2026
- Korrektur (Option „Statusabzeichen“, NSINFO_CSSSTATUS): Die allein angezeigten Statuspunkte (Piktogrammmodus, z. B. die Spalte „Status“ der verknüpften Objekte einer Bestellung oder Rechnung) wurden vom Stylesheet ausgeblendet (Markierungen fa-statutX mit display: none); sie werden jetzt als Punkt in der Farbe des Status angezeigt und bleiben ausgeblendet, wenn sie von einer Bezeichnung oder Referenz begleitet werden (Abzeichen an der Bezeichnung)

## 23.8.6 - 30/10/2026
- Administrationsregisterkarten aller NS INFO-Module (Leiste mit der Registerkarte ChangeLog): gleiche Darstellung wie die Unterregisterkarten (oben abgerundet, weicher Hintergrund beim Überfahren und fett auf der aktiven Registerkarte, farbige Linie unter der aktiven Registerkarte), über nsinfo.css.php; Unterregisterkarten für alle Module verfügbar (Klassen .nsinfo-subtabs / .nsinfo-subtab, .active)

## 23.8.5 - 30/10/2026
- Neu: Uhrzeitauswahl nach Art von Android (js/modules/timePicker.js, PHP-Funktion nsinfoTimePickerLoad(), JavaScript-Funktion nsinfoTimePicker()): zuerst die Stunde auf dem Zifferblatt (äußerer Ring von 1 bis 12, innerer Ring von 13 bis 00), dann die Minuten, mit Maus oder Finger (drücken, ziehen, loslassen), Schaltflächen Jetzt / Löschen / Abbrechen / OK, auf dem Handy als Blatt am unteren Bildschirmrand, ohne Bibliothek; Stile in nsinfo.css.php (.nsinfo-clock)
- Kalender: Option `single: true` von nsinfoRangePicker(), um einen einzelnen Tag zu wählen (ein Monat, ein Klick, Anfang = Ende), für Felder mit nur einem Datum

## 23.8.4 - 29/10/2026
- Einstellungen: Der Typ text von nsinfoSetup() zeigt den Standardwert (`default`, falls es ein Text ist) vor, solange nichts gespeichert ist
- Einstellungen: Der Typ sellist von nsinfoSetup() akzeptiert `addurl` (und `addtitle`): Schaltfläche + am Ende der Auswahlliste, um ein neues Element zu erstellen
- Einstellungen: Farbfeld von nsinfoSetup() als moderne native Farbauswahl (statt der Dolibarr-Auswahl mit Hexadezimalcode), gespeichert, sobald die Farbe gewählt ist
- Einstellungen: nsinfoSetup() speichert alle Einstellungsfelder bei Änderung automatisch (Text, Zahl, Farbe, Textbereiche, Listen, Datumsangaben), ohne die Seite neu zu laden (bei Änderung des Feldes wie beim Klick auf Aktualisieren oder bei der Eingabetaste), mit einem grünen Häkchen am Ende des geänderten Feldes nach dem Speichern (1 Sekunde angezeigt; rotes Kreuz bei Fehler), für alle Module

## 23.8.3 - 29/10/2026
- Sicherheit: nsinfoAction() verlangt das Sicherheitstoken für GET-Aktionen, die eine Konstante ändern (aktivieren / deaktivieren, set_*, del_*, reset, settxt…); die Links der Einstellungsschalter (Karte, Felder sichtbar / Pflichtfeld) enthalten jetzt das Token; ein Link ohne Token (Module, die noch keines haben) wird nur akzeptiert, wenn er von einer Seite derselben Website kommt (Kopfzeile Referer); die Aktion listsel bleibt ohne Token zulässig (Rückkehr nach dem Anlegen einer Karte über die Schaltfläche „+“)

## 23.8.2 - 27/10/2026
- Neu: Zeitraumkalender zwischen zwei Daten (js/modules/rangePicker.js, PHP-Funktion nsinfoRangePickerLoad(), JavaScript-Funktion nsinfoRangePicker()): Auswahl mit Maus oder Finger durch Ziehen von einem Tag zum anderen (der Bereich liefert Anfangs- und Enddatum) oder ein Klick auf den ersten und dann auf den letzten Tag, zwei Monate nebeneinander, arbeitsfreie Tage ausgegraut, Anzahl der Tage, auf dem Handy als Blatt am unteren Bildschirmrand, ohne Bibliothek; Stile in nsinfo.css.php (.nsinfo-cal, .nsinfo-period-chip)

## 23.8.1 - 26/10/2026
- Einstellungen, Typ warehouse: Das mit der Schaltfläche „+“ erstellte Lager wird ausgewählt und in den Einstellungen gespeichert (Rückkehr von der Lagerkarte mit der Aktion listsel)

## 23.8.0 - 24/10/2026
- Neu: Ordner backport/ für NS INFO-Module, die mit dem ModuleBuilder von Dolibarr 23 erstellt wurden: Funktionen getDolDefaultContextPage(), dolBuildUrl() und getCallerInfoString(), übernommen aus Dolibarr 23.0.4, nur geladen, wenn Dolibarr älter als Version 23 ist; vom Modul einzubinden mit dol_include_once('/nsinfo/backport/backport.inc.php') (Kompatibilität dieser Module ab Dolibarr 20)
- Einklappbares Menü: nsinfoMenuMinimize($mainmenu, 0, …) berechnet die Position des Eintrags „Menü einklappen“ selbst (neue Funktion nsinfoMenuMinimizePosition()): nach den Einträgen des Moduls, bei jeder Aktivierung gleich und ohne Kollision mit dem Eintrag eines anderen Moduls (Saturne…); behebt „Menu entry (all,2012,) already exists“ bei der Aktivierung; eine vom Modul vorgegebene Position bleibt erhalten

## 23.7.2 - 22/10/2026
- Einstellungen, Typ link: Option 'row' => 1, um den Link in einer Tabellenzeile anzuzeigen (Bezeichnung mit Infoblase 'Tooltip', Text 'linklabel', Piktogramm 'picto', 'col', 'sametab', um im selben Tab zu öffnen); ohne 'row' bleibt die Anzeige unverändert
- Einstellungen, Typ seltags (Kategorie): gespeicherter und vorausgewählter Wert (Aktionen listsel oder multilistsel mit 'multiple' => 1), standardmäßig einfache Liste, Schaltfläche „+“, um eine Kategorie des Typs ('typtag') zu erstellen und danach zu den Einstellungen zurückzukehren (Recht zum Erstellen von Kategorien)

## 23.7.1 - 22/10/2026
- Einstellungen: Spaltenüberschriften „Parameter“ / „Wert“ fett (css/nsinfo.css.php)
- Einstellungen: neue Klasse „nssep“ für den Typ sep ('class' => 'nssep'): gut sichtbares Trennzeichen, violette Linie darüber, heller Hintergrund, violetter fetter Text
- Korrektur: Einstellungen, überflüssiges </td> bei den Typen bool, bool3 und rec (HTML der Tabelle)

## 23.7.0 - 11/10/2026
- Neu: Ablagezone für Dateien nsinfoDropZone() (lib/nsinfo.lib.php, js/modules/dropZone.js): Drag & Drop oder Klick, sofortiger Versand per Formular; Bezeichnungen in den 5 Sprachen
- Neue Einstellung „Eingeklapptes Menü: Einträge der Aufklappmenüs anzeigen“: im eingeklappten Menü bleiben die Symbole der Gruppeneinträge sichtbar (deaktiviert: nur die Haupteinträge)
- Auf Symbole eingeklapptes Menü: Einträge gleicher Breite, im Menü zentriert, Symbol in der Mitte (css/nsinfo.css.php)
- Neu: Gruppen von Aufklappmenüs, Funktionen nsinfoMenuGroupParent() und nsinfoMenuGroupChild() (lib/nsinfo.lib.php), die dem „prefix“ der Einträge des linken Menüs hinzugefügt werden: die Einträge einer Gruppe werden mit ihren Untermenüs unter dem übergeordneten Eintrag angeordnet, der einen Pfeil erhält, um sie mit seinen eigenen Untermenüs auf- und zuzuklappen (ein einzelner übergeordneter Eintrag macht seine Untermenüs aufklappbar; Option, um die Gruppe unter dem Block des übergeordneten Eintrags statt darin anzuzeigen); Auswahl im Browser gespeichert, bei einer Seite der Gruppe automatisch geöffnet; ausgeblendet, wenn das Menü auf Symbole eingeklappt ist, dann bleiben nur die Haupteinträge (js/modules/menu.js, css/nsinfo.css.php)

## 23.6.0 - 11/10/2026
- Neu: Funktion nsinfoMenuMinimize() (lib/nsinfo.lib.php) und Skript js/modules/menu.js: Menüeintrag „Menü einklappen“ für die Module, der das linke Menü auf seine Symbole einklappt oder wieder ausklappt; Auswahl im Browser gespeichert (gleiche Technik wie das Modul Saturne); Bezeichnungen in den 5 Sprachen; Modul erneut aktivieren, um das Skript zu laden; im eingeklappten Modus werden Untermenüs (ohne Symbol) und Trennlinien ausgeblendet und die Blöcke ohne vertikalen Abstand verdichtet

## 23.5.1 - 11/10/2026
- Korrektur: Einstellungen, Zeilenende-Tag der Tabelle zweimal ausgegeben (Typen sep, tabdeb, tabdeb2) oder ohne offene Zeile (tabfin, hidden, titletab, titletabdesc, link)
- Korrektur: Einstellungen, Typen selectsocid und seluser, Optionen typecompany und showempty ignoriert (Variable $desk statt $desc)
- Französische Sprachdatei: Lizenzkopf der Datei object.lang; „statut“ statt „status“

## 23.5.0 - 10/10/2026
- Neu: deutsche, italienische und spanische Übersetzungen; englische Übersetzung vervollständigt (Datei object.lang, Texte des Moduls und der Seite Über anstelle der Beispieltexte); Titel der Startseite des Moduls (NsinfoArea) übersetzt
- Korrektur: Einstellungen, Typ boolall („Alle aktivieren / alle deaktivieren“), Zeilenende-Tag der Tabelle zweimal ausgegeben

## 23.4.0 - 04/10/2026
- Neues Logo des Moduls (NS-INFO-Kugel + Puzzleteile), auch vor den Registerkarten Einstellungen, ChangeLog und Über

## 23.3.1 - 01/10/2026
- Einstellungen: Option „Alle aktivieren / alle deaktivieren“ für eine Gruppe von Schaltern (Typ boolall)

## 23.3.0 - 28/09/2026
- Auswahl von Tags

## 23.2.3 - 25/08/2026
- fetch_extrafield()

## 23.2.2 - 25/08/2026
- Korrektur PHP 8

## 23.2.1 - 03/08/2026
- CSS für die Status erzwingen

## 23.2.0 - 03/08/2026
- Änderung der URL Ticket

## 23.1.2 - 30/07/2026
- Korrektur beim Hinzufügen einer Datei im Dokumentbereich (CSS-Korrektur)

## 23.1.1 - 21/07/2026
- Korrektur PHP-8-Warnung

## 23.1.0 - 12/07/2026
- Verwaltung des Bildimports hinzugefügt

## 23.0.3 - 09/07/2026
-  Fix #20: Warnung in setup.lib.php, wenn das Piktogramm nicht definiert ist

## 23.0.2 - 09/06/2026
- Typ textarea2 hinzugefügt

## 23.0.1 - 14/05/2026
- Korrektur im Zusammenhang mit dem Modul BomPdf

## 23.0.0 - 07/05/2026
- PHP 8: Korrektur von SelectDate

## 22.0.2 - 17/04/2026
- 'picto' bei 'titletab' hinzugefügt

## 22.0.0 - 28/03/2026
- Ausrichtung der Versionen der NSINFO-Nummerierung
- Option: sep Spaltenverbindung (Argument col = Anzahl der Spalten, title = Titel, class = 'center')

## 4.2.0 - 04/03/2026
- Korrektur PHP 8

## 4.1.3 - 06/02/2026
- Einstellung der Tabellen Spalten 1, 2 und 3
  - ('type' => 'tabdeb', 'td1'=>70, 'td2'=>15, 'td3'=>15)

## 4.1.2 - 03/02/2026
- Option für einen Zeilenumbruch in den Konfigurationen type=>sep hinzugefügt

## 4.1.1 - 02/01/2026
- Anzeige einer Einheit in den Abmessungen der Einstellungen hinzugefügt ('unit'=>'px')

## 4.1.0 - 21/12/2025
- Hidden-Wert für die Parametertabellen hinzugefügt

## 4.0.9 - 18/12/2025
- Option für Mehrfachauswahl in einer Liste hinzugefügt

## 4.0.8 - 16/12/2025
- Option Datum in den Einstellungen

## 4.0.7 - 09/12/2025
- Übersetzung hinzugefügt

## 4.0.6 - 25/11/2025
- Datumsfeld in den Einstellungen hinzugefügt

## 4.0.5 - 05/08/2025
- Versionsnummer des Frameworks in der Störungsmeldung der anderen Module hinzugefügt
- Versionsnummer des Frameworks auf der Seite „Über“ der anderen Module hinzugefügt

## 4.0.4 - 25/06/2025
- Korrektur Bool3 (Token)

## 4.0.3 - 24/06/2025
- Typ bool (bool3) hinzugefügt, mit dem eine Information umgeschaltet werden kann

## 4.0.2 - 15/06/2025
- Integration in GitHub

## 4.0.1 - 23/05/2025
- Prüfung der Dolibarr-Version für die Funktion isModEnabled

## 4.0.0 - 15/05/2025
- Erstellung einer Einstellung
- Optionen:
  - Sichtbare Modulversion anzeigen (falls möglich)
  - Suche nach der Version der Module deaktivieren

- Funktion hinzugefügt, mit der das Modul GMAO mit einem bestimmten Recht auf den Verwaltungsbereich zugreifen kann

## 3.0.1 - 23/04/2025
- Textarea-Feld für die Einstellungen hinzugefügt

## 3.0.0 - 06/04/2025
- Aktualisierung der Angaben zur SARL
- Änderung des Symbols des ChangeLog
- Änderung des Supportbereichs
- Änderung von „Über“ (gemeinsame Seite der Module)

## 2.1.1
- Rückwärtskompatible Funktion hinzugefügt

## 2.1.0
- Aktualisierung auf PHP 8

## 2.0.15
- Korrektur von „Über“ für Factory

## 2.0.14
- Anpassung von ChangeLog und „Über“ je nach Modul

## 2.0.13
- Korrektur PHP 8.2

## 2.0.12
- Menü, mit dem Felder aktiviert oder deaktiviert werden können

## 2.0.11
- Schaltfläche Ändern mit eigener Aktion hinzugefügt ('type' => 'rec', 'btupdate'=>'btupdate')

## 2.0.10
- Funktion auf Administratorebene hinzugefügt

## 2.0.9
- Integration der modulspezifischen Anpassungen

## 2.0.8
- Fix CSS

## 2.0.7
- Änderung der Registerkarte „Über“

## 2.0.6
- Zusätzliche Einstellung zur Produktauswahl

## 2.0.5
- Einstellung Lager

## 2.0.4
- Funktion zur E-Mail-Verwaltung hinzugefügt

## 2.0.3
-Funktionen dumpn, vardtest und var2d hinzugefügt, wenn die Variable NSINFODEBBUG = 1 gesetzt ist
dol_include_once('/nsinfo/lib/phpversif.lib.php');

## 2.0.2
- Funktion zur Mitwirkung auf der Seite „Über“ hinzugefügt („NSINFOAboutDesc5“)

## 2.0.1
- Liste „selliststring“ hinzugefügt, die als Zeichenkette verarbeitet wird

## 2.0.0
- Aktualisierung für PHP 8

## 1.1.10
- Zusätzlicher Filter für die Produktliste hinzugefügt

## 1.1.9
- Passwortfeld hinzugefügt
- Änderung des Links zu den Dokumentationen

## 1.1.8
- Liste der Projekte hinzugefügt

## 1.1.7
- Aufrufe von $conf->global entfernt

## 1.1.6
- Produktauswahl hinzugefügt

## 1.1.5
- Korrektur der Auswahl über eine Liste

## 1.1.4
- Korrektur einer PHP-8-Warnung

## 1.1.3
- CSS-Integration

## 1.1.2
- Auswahl eines Unternehmens hinzugefügt

## 1.1.1
- Benutzerauswahl hinzugefügt

## 1.1.0
- PHP 8

## 1.0.14
- Auswahl eines Lagers hinzugefügt

## 1.0.13
- Funktion zum Abrufen der Konstanten hinzugefügt

## 1.0.12
- Link in den Einstellungen hinzugefügt
- Funktion zur Farbverwaltung (setColorTxtDpp, setColorDrawDpp)

## 1.0.11
- Ermöglicht HTML in den Übersetzungen der Optionen

## 1.0.9
- Korrektur CSRF Option ON/OFF

## 1.0.8
- Zugriff auf Störungen von der Seite „Über“ aus hinzugefügt

## 1.0.7
- Versionsverfolgung im Zusammenhang mit dem Dolistore hinzugefügt
- ChangeLog hinzugefügt

## 1.0.6
- Felder vom Typ DolEditor hinzugefügt

## 1.0.3
- Funktion zur Verwaltung von Listen hinzugefügt

## 1.0.2
- Bibliothek zur Formatierung der Moduleinstellungen

## 1.0.0
- Erstversion
