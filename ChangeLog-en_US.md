# CHANGELOG NSINFO FOR [DOLIBARR ERP CRM](https://www.dolibarr.org)

## 24.1.5 - 27/12/2026
- Mass actions, standard for NS INFO modules: `nsinfoMassBar()` bar floating at the bottom of the screen as soon as a row is ticked (count, menu, choice and confirmation, "Unselect all"); "Select all" box per table `nsinfoMassAll()`

## 24.1.4 - 27/12/2026
- About tab: link to the NSINFO store (store.ns-info.fr) next to the Dolistore

## 24.1.3 - 24/12/2026
- Performance: the framework's CSS files no longer block the session and stay in the browser cache. After the update, press Ctrl+F5 once.
- Multilingual module ChangeLog page: the module's ChangeLog-<language>.md file (e.g. ChangeLog-de_DE.md) is displayed in the user's language, otherwise ChangeLog.md
- ChangeLog and presentation of nsinfo translated into English, German, Spanish and Italian
- Security: the back link of the ChangeLog, About and Translation pages now only accepts internal addresses
- Settings backup: a module's own data (tables) is also included in the JSON when the module provides <module>CfgExportData() and <module>CfgImportData() ("Include the module data" box ticked by default, with the number of records; the whole import is cancelled if the data cannot be saved)

## 24.1.1 - 11/12/2026
- Settings, "shortcut" type: the refusal message for a key combination shows the typed combination again (%s kept in the texts passed to the browser)
- js/shortcut.js: copyright header completed

## 24.1.0 - 08/12/2026
- Settings: new "shortcut" type (keyboard shortcut): capture of the combination, refusal of combinations used by the browser, the system or Dolibarr (access keys), "Suggest" button that saves a free combination; js/shortcut.js (window.nsinfoShortcut.combo / match / refusal) reusable by modules; a capture in progress is cancelled by a new click, by "Suggest", by a click outside the setting or by Esc
- ChangeLog and About pages of modules: descriptor found whatever the letter case of its file name (e.g. modProjectPro.class.php)
- ChangeLog and About pages of modules: constants read with getDolGlobalString() / getDolGlobalInt() and the GMAO right checked with hasRight() (no more direct access to $conf->global or $user->rights)
- Setup > Modules (Available app/modules): framework logo to the right of the filter bar, quick access to the NSINFO - Framework settings (adminmodules hook)
- Settings: two options for e-mails, "E-mails: attach the images pasted into the text (signatures)" (signatures with a pasted logo: no more red-cross square in Outlook) and "attach the images of the media" to the message; they enable the Dolibarr constants MAIN_MAIL_ADD_INLINE_IMAGES_IF_DATA and MAIN_MAIL_ADD_INLINE_IMAGES_IF_IN_MEDIAS
- Code: comments translated into French, header of css/nsinfostatus.css.php corrected

## 24.0.12 - 04/12/2026
- GMAO module About page: the line "With the participation of Régis Pailhes (ADEO EXPO)" is displayed again with the older GMAO versions (text provided by NSINFO in the five languages)
- Load time: Dolibarr's Font Awesome version is read only once per page (nsinfoDolibarrFontAwesomeVersion, called for each icon by nsinfoFaIcon), instead of reading the theme folder for each icon
- Code and language files: comments translated into French

## 24.0.10 - 01/12/2026
- NSINFO modules ("Enabled" tab): a click on the module name or on the new "Setup" column opens the module's setup page in a new tab
- Languages: the "setting(s) reset to zero" message of the settings backup translated into German, Spanish and Italian (key NsinfoCfgReset)
- Code and language files: comments translated into French, file headers corrected (file name and module)

## 24.0.7 - 25/11/2026
- Code: comments translated into French

## 24.0.6 - 24/11/2026
- New "NS INFO modules" tab in the nsinfo settings: list of installed NS INFO modules (icon, name, folder, version, status), enabling / disabling of each module, reloading (disable then enable again, settings kept) of one module or of all enabled modules in one click ("Reload enabled modules": disabled modules are not touched), in two vertical sub-tabs: enabled modules and disabled modules (a module that is enabled or disabled moves to the other sub-tab), enabling of disabled modules in one click
- NS INFO modules: dates of last installation (activation, from this tab or from the Dolibarr module list), of last update (version change recorded) and of last reactivation (reload) of each module, kept in the new table llx_nsinfo_modhistory (ModuleBuilder object Modhistory); lists in the format of Dolibarr lists: search line (name, folder or description; version), sortable columns (module, version, dates), folder and description under the module name
- Administration: coloured Font Awesome 7 icons (Setup, ChangeLog and About tabs of nsinfo, sub-tabs of the translation and of the settings backup, ↺ icon to reset all modules to default, links to the translation services) instead of grey icons or Dolibarr's Font Awesome icons
- Module logo: red badge (red disc, puzzle pieces unchanged) instead of purple
- Module name in the modules list: "NSINFO - Framework" (instead of "Nsinfo"), in the five languages
- Code comments translated into French (period picker, media, ODT template)

## 24.0.5 - 24/11/2026
- New function `nsinfoCanSetup($module)`: access to a module's settings for an administrator or a user with the module's `setup` / `write` right; the shared ChangeLog, About and Settings backup tabs use it (Automatic translation remains reserved for administrators, since it touches the API keys shared by all modules); module name filtered in ChangeLog and About before its files are included (so a module can open its settings without Dolibarr administrator rights)
- Code comments still in English translated into French (including the About, ChangeLog and Translation pages, document templates and media gallery)

## 24.0.2 - 22/11/2026
- New function `nsinfoIsPwaApp()`: true when the page is displayed in the installable application of the nspwadolibarr module (marker `nspwa_app` set by its script, or opening page of the application marked `nspwa=1`); NS INFO modules use it to switch off their desktop features in the application without being disabled
- Font Awesome 7 icons: space between the icon and the text when the class `paddingright` or `pictofixedwidth` is given (settings tabs)
- Code comments translated into French

## 24.0.0 - 17/11/2026
- Font Awesome Free 7.3.1 (free) shipped with the framework (`fontawesome/`, licence included) and usable by all modules: classes prefixed `nsfa` (e.g. `<i class="nsfa nsfa-solid nsfa-table-list">`), font named "NS Font Awesome 7", so no conflict with Dolibarr's Font Awesome 5.15 (its icons remain unchanged). Loaded by `css/nsfa.css.php` only if Dolibarr's Font Awesome is older than 7 (`nsinfoFontAwesomeLoaded()`, `nsinfoDolibarrFontAwesomeVersion()`); `nsinfoFaIcon($nom, $couleur, $style, $classes)` returns the `nsfa-*` classes, or Dolibarr's `fa-*` classes when it already embeds version 7. Disable then re-enable the module to declare the style sheet
- About (of nsinfo and of all NS INFO modules): "Shop" line with the clickable link https://store.ns-info.fr, in the shop colours (purple #5A2D82), below the link to the Wiki documentation (5 languages)

## 23.9.11 - 16/11/2026
- README: warranty period set to permanent (taken over by the documentation import file and by toolsdolistore)
- Documentation: sections on default setting values, settings backup, automatic translation and HTML code import

## 23.9.10 - 15/11/2026
- Library (`lib/nsinfo.lib.php`): generic functions to give an existing user the rights a module needs: `nsinfoRightId()`, `nsinfoRightsState()` (state of each right) and `nsinfoGiveRights()` (adds the missing rights, reports those whose module is not enabled)

## 23.9.9 - 12/11/2026
- Vertical sub-tabs: the ↺ icon of a sub-tab whose settings are not at their default value is clickable (`nsinfoSectionResetFlag()`, action `nsinforesetsection` of `nsinfoAction()`): one click resets that sub-tab's settings to default; the list of the sub-tab's settings is passed (sections that are not `titletab` blocks); taken over by nssubtotal, nsfreeline, nsexportlist, transuserplus and nstranslate

## 23.9.8 - 10/11/2026
- Automatic translation (admin/trad_module.php): the "Translation API" and "Translated fields" sub-tabs are vertical (list on the left, content on the right), like the module's other settings

## 23.9.7 - 10/11/2026
- Settings (enrauto): a date field (selDate, Dolibarr calendar) is also saved when the day is picked in the calendar (jQuery UI does not send a "change" event when the calendar has an onSelect function, so dpChangeDay() is intercepted); the "Now" link of the date field also saves; a date typed by keyboard is still saved on change

## 23.9.6 - 10/11/2026
- Automatic translation of an HTML text with a provider that only translates plain text (MyMemory, Lingva): the markup is kept (bold, lists, links, colours), only the texts between the tags are translated, one by one, and put back in place (nsinfoTradHtmlNodes())

## 23.9.5 - 09/11/2026
- Period / day calendar (rangePicker.js): dates can also be typed in fields at the top of the calendar (28/02/2026, 28.2.26, 280226, or 28/02 for the current year, according to the day / month / year order of the language; two-digit year: 20xx up to 20 years in the future, otherwise 19xx, so 10/05/75 gives 1975); Enter or leaving the field reads the date, Enter on a complete period applies it, an invalid date is outlined in red; the first field is ready for typing when the calendar opens (not on phones)
- Settings different from the default value: a text, number, colour or list setting with no saved value is at its default value (displayed and used): no more warning nor ↺ icon for it
- Automatic translation: list of languages of the chosen provider (nsinfoTradLanguages(): requested from its API for DeepL, Google, Azure, LibreTranslate, Lingva; kept for one day, falls back to the 5 languages); nsinfoTradTranslate() and ajax/translate.php accept a provider language code (fr, pt-BR, EN-US…) in addition to index 1 to 5
- Automatic translation (ajax/translate.php): when the nstranslate module (On-demand translation) is enabled, only users who have its "Use on-demand translation" right can translate (without this module, behaviour unchanged)
- Settings: signal "settings different from the default value" on every admin page: nsinfoIsDefault(), nsinfoDefaultsBySection() and nsinfoDefaultsNotice() (number of modified settings + ↺ link "Reset all to default", action nsinforesetall of nsinfoAction()); texts in the 5 languages
- Settings backup: on import, the module's settings absent from the file are reset to zero (constant deleted, the module goes back to its default value); passwords, keys and tokens are kept if the file was made without them (the export says whether it contains any); first-activation markers are kept

## 23.9.4 - 09/11/2026
- nsinfoSetup() (enrauto): the "Modify" button is hidden in self-saving forms; the "Default value" button is hidden too, the ↺ icon in front of the setting replaces it; the "Saved" message is no longer displayed on the next page after a self-save (errors are still reported)

## 23.9.3 - 09/11/2026
- Tabs of the module administration pages (css/nsinfo.css.php): extra line removed under the tabs and under the sub-tabs (the frame that follows no longer has a top border); concerns all ChangeLog / About tabbed pages of NS INFO modules

## 23.9.2 - 07/11/2026
- Automatic translation (trad_module.php): settings specific to each module or common to all (choice in the page); a module can impose one or the other with a <module>TradScope() function returning 'global' or 'module' (the page then shows the scope without a choice); the list of fields with the picto is always specific to the module; <module>TradPositionForced() imposes the position of the picto (note shown instead of the choice); texts in the 5 languages
- Settings backup of a module: generic page admin/config_module.php?namemodule=<module>, on the principle of changelog_module.php and trad_module.php (tab code "configmodule", added by each module in its AdminPrepareHead); export to a JSON file named <module>_parametres_<société>_<date>.json (format "nsinfo-module-config") of the module constants chosen from a list, passwords / keys / tokens excluded unless the box is ticked; import by drag and drop or pasted text into another Dolibarr (only the module's constants are accepted, token required, file of another module refused); the constant details are only shown if "Show the detail of the settings" is ticked (otherwise a summary and an export of everything except sensitive data); the tab always sits just before "ChangeLog"; texts in the 5 languages

## 23.9.1 - 06/11/2026
- nsinfoSetup(): the "reset to default" icons appear and disappear immediately after each change (switch or field), without reloading the page
- nsinfoSetup(): a ↺ "reset to default" icon in front of each setting that declares a default value (key "default"), visible only if the value differs; the type "resetdefault" resets the declared default values
- nsinfoSetup(): new type "resetdefault" (list of constants in "keys", "Reset to default" button with confirmation, deletes the constants to return to the module's default values; handled in nsinfoAction, token required)

## 23.9.0 - 05/11/2026
- Automatic translation shared by NS INFO modules: library lib/autotrad.lib.php (DeepL API Free / Pro, Google Cloud Translation, Microsoft Azure Translator, LibreTranslate, MyMemory, Lingva Translate; functions nsinfoTradTranslate(), nsinfoTradActiveProvider(), nsinfoTradLangIndex()) and ajax/translate.php (text, target language, HTML or not; source language = user's language)
- Settings page admin/trad_module.php?namemodule=<module>, on the principle of changelog_module.php: choice of the API from a list, settings useful for each of them (NSINFO_TRAD_* constants), operating conditions and test; it is not displayed in the nsinfo module, each module adds the tab in its AdminPrepareHead (tab code "trad")
- Automatic translation: colour of the picto adjustable in the admin page (green by default, NSINFO_TRAD_COLOR, button to go back to green)
- Automatic translation: the picto only appears on the ticked fields, in a "Fields with the picto" sub-tab of the admin page (the other sub-tab "API and display" keeps the API, scope, position and colour; list provided by the module with the function <module>TradFields(), constant NSINFO_TRAD_FIELDS, no field by default; functions nsinfoTradFields() / nsinfoTradFieldEnabled())
- HTML code import by drag and drop (lib/htmlimport.lib.php, 5 languages): nsinfoHtmlDropZone($champ) (zone on an HTML field, replacement after confirmation), nsinfoHtmlImportDialog() (button and file drop window) and nsinfoHtmlToStored() (storage format of HTML code typed as text), usable by all modules
- Automatic translation: settings common to all Dolibarr modules or specific to one module, chosen in the admin page (option "Scope of the settings", constants NSINFO_TRAD_SCOPE_<MODULE> and NSINFO_TRAD_<MODULE>_*); a calling module does nsinfoTradContext('<module>') before using the library (ajax/translate.php accepts the module parameter)
- Automatic translation: the "Translate" button becomes a simple picto (fa-language) next to the field, present only when an API is configured; its position is set in the admin page (to the right of the field, or inside the field at top or bottom right: NSINFO_TRAD_POSITION); functions nsinfoTradWrapOpen() / nsinfoTradPictoHtml() / nsinfoTradCss() for the other modules
- Automatic translation: texts of the tab translated into the 5 languages (fr, en, de, it, es), links to the account / API key creation page of each service (opened in a new tab)

## 23.8.10 - 04/11/2026
- Settings (nsinfoSetup), "color" type: the colour selector shows the default value ('default') as long as no colour is saved
- Settings (nsinfoSetup), "bool" type: 'picto' option to display a picto in front of the label
- Vertical tabs layout (list on the left, content on the right): nsinfoVerticalTabsStart() / nsinfoVerticalTabsEnd(), same tab array as dol_get_fiche_head

## 23.8.9 - 04/11/2026
- Settings (nsinfoSetup), "warehouse" type in single selection: stock picto in front of the list, as in multiple selection
- Period calendar: exclusive option (the last day is the return day: from 4 to 6 = 2 days, one day minimum) for the number of days displayed, used by the loan of digipickupreturn

## 23.8.8 - 03/11/2026
- Settings (nsinfoSetup), "warehouse" type: single or multiple selection (option 'multiple' => 1, identifiers separated by commas, like the multiple category), saved at each change; the single drop-down list is displayed without the right arrow, as the multiple selection, including on the first row of the table (the class is set on a container: the form of the first row, nested in the table's form, is ignored by the browser); the "Update" button is removed (it no longer served any purpose) and the + button adds the created warehouse to the selection (new multiadd action of nsinfoAction, warehouse of the entity checked)

## 23.8.7 - 02/11/2026
- Fix (option "Force the CSS for the objects status", NSINFO_CSSSTATUS): status dots displayed alone (picto mode, for example the "Status" column of the linked objects of an order or an invoice) were hidden by the style sheet (fa-statutX markers in display: none); they are now shown as a dot in the status colour, and stay hidden when they accompany a label or a reference (badge carried by the label)

## 23.8.6 - 30/10/2026
- Administration tabs of all NS INFO modules (bar containing the ChangeLog tab): same presentation as the sub-tabs (rounded top, soft background on hover and bold on the active tab, coloured line under the active tab), via nsinfo.css.php; sub-tabs available for all modules (classes .nsinfo-subtabs / .nsinfo-subtab, .active)

## 23.8.5 - 30/10/2026
- New: time-picker clock in the style of Android (js/modules/timePicker.js, PHP function nsinfoTimePickerLoad(), JavaScript function nsinfoTimePicker()): the hour on the dial (outer ring from 1 to 12, inner ring from 13 to 00), then the minutes, with the mouse or finger (press, slide, release), Now / Clear / Cancel / OK buttons, sheet at the bottom of the screen on mobile, no library; styles in nsinfo.css.php (.nsinfo-clock)
- Calendar: `single: true` option of nsinfoRangePicker() to choose a single day (one month, one click, start = end), for fields with a single date

## 23.8.4 - 29/10/2026
- Settings: the text type of nsinfoSetup() pre-displays the default value (`default`, if it is a text) as long as nothing is saved
- Settings: the sellist type of nsinfoSetup() accepts `addurl` (and `addtitle`): + button at the end of the selection list to create a new item
- Settings: colour field of nsinfoSetup() as a modern native colour picker (instead of Dolibarr's hexadecimal code picker), saved as soon as the colour is chosen
- Settings: nsinfoSetup() automatically saves all settings fields on change (text, number, colour, text areas, lists, dates), without reloading the page (on field change, on clicking Update or pressing Enter), with a green tick at the end of the modified field once saved (shown for 1 second) (red cross on failure), for all modules

## 23.8.3 - 29/10/2026
- Security: nsinfoAction() requires the security token for GET actions that change a constant (enable / disable, set_*, del_*, reset, settxt…); the setting switch links (form, visible / required fields) now carry the token; a link without token (modules that do not carry one yet) is still accepted only if it comes from a page of the same site (Referer header); the listsel action is still accepted without token (return from creating a record via the + button)

## 23.8.2 - 27/10/2026
- New: range calendar between two dates (js/modules/rangePicker.js, PHP function nsinfoRangePickerLoad(), JavaScript function nsinfoRangePicker()): selection with the mouse or finger by dragging from one day to another (the range gives the start and end bounds), or a click on the first day then a click on the last one; two months side by side, non-working days greyed, number of days, sheet at the bottom of the screen on mobile, no library; styles in nsinfo.css.php (.nsinfo-cal, .nsinfo-period-chip)

## 23.8.1 - 26/10/2026
- Settings, warehouse type: the warehouse created with the + button comes back selected and saved in the settings (return from the warehouse card with the listsel action)

## 23.8.0 - 24/10/2026
- New: backport/ folder for NS INFO modules built with the Dolibarr 23 ModuleBuilder: functions getDolDefaultContextPage(), dolBuildUrl() and getCallerInfoString() taken from Dolibarr 23.0.4, loaded only if Dolibarr is older than 23; to be included by the module with dol_include_once('/nsinfo/backport/backport.inc.php') (compatibility of these modules from Dolibarr 20)
- Collapsible menu: nsinfoMenuMinimize($mainmenu, 0, …) computes the position of the "Collapse the menu" entry itself (new function nsinfoMenuMinimizePosition()): after the module's entries, stable from one activation to the next and without collision with another module's entry (Saturne…); fixes "Menu entry (all,2012,) already exists" on activation; a position given by the module is still used

## 23.7.2 - 22/10/2026
- Settings, link type: option 'row' => 1 to display the link in a table row (label with tooltip 'Tooltip', text 'linklabel', picto 'picto', 'col', 'sametab' to open in the same tab); without 'row', display unchanged
- Settings, seltags type (category): saved value (listsel actions, or multilistsel with 'multiple' => 1) and preselected, simple list by default, + button to create a category of the type ('typtag') then return to the settings (right to create categories)

## 23.7.1 - 22/10/2026
- Settings: column titles "Parameter" / "Value" in bold (css/nsinfo.css.php)
- Settings: new class "nssep" for the sep type ('class' => 'nssep'): clearly visible separator, purple line above, light background, bold purple text
- Fix: settings, extra </td> tag on the bool, bool3 and rec types (table HTML)

## 23.7.0 - 11/10/2026
- New: file drop zone nsinfoDropZone() (lib/nsinfo.lib.php, js/modules/dropZone.js): drag and drop or click, immediate sending by form; labels in the 5 languages
- New setting "Collapsed menu: show the entries of the drop-down menus": when the menu is collapsed, the icons of the group entries stay displayed (disabled: only the main entries)
- Menu collapsed to its icons: entries of the same width, centred in the menu, icon in the middle (css/nsinfo.css.php)
- New: drop-down menu groups, functions nsinfoMenuGroupParent() and nsinfoMenuGroupChild() (lib/nsinfo.lib.php) to add to the "prefix" of the left menu entries: the entries of a group are arranged, with their sub-menus, under the parent entry, which gets an arrow to unfold / fold them with its own sub-menus (a lone parent entry makes its sub-menus drop-down; option to display the group under the parent entry's block rather than inside it); choice remembered in the browser, open by default on a page of the group; hidden when the menu is collapsed to its icons, only the main entries stay (js/modules/menu.js, css/nsinfo.css.php)

## 23.6.0 - 11/10/2026
- New: nsinfoMenuMinimize() function (lib/nsinfo.lib.php) and js/modules/menu.js script: "Collapse the menu" entry for modules, which collapses the left menu to its icons or restores it, choice remembered in the browser (same technique as the Saturne module); labels in the 5 languages; re-enable the module to load the script; in collapsed mode, sub-menus (without icon) and separators are hidden and blocks tightened, without vertical spacing

## 23.5.1 - 11/10/2026
- Fix: settings, end-of-row tag of the table printed twice (sep, tabdeb, tabdeb2 types) or without an open row (tabfin, hidden, titletab, titletabdesc, link)
- Fix: settings, selectsocid and seluser types, typecompany and showempty options ignored ($desk variable instead of $desc)
- French language: licence header of the object.lang file; "statut" instead of "status"

## 23.5.0 - 10/10/2026
- New: German, Italian and Spanish translations; English translation completed (object.lang file, module texts and About page texts instead of sample texts); home page title of the module (NsinfoArea) translated
- Fix: settings, boolall type ("Enable all / disable all"), end-of-row tag of the table printed twice

## 23.4.0 - 04/10/2026
- New module logo (NS INFO ball + puzzle pieces), also in front of the Settings, ChangeLog and About tabs

## 23.3.1 - 01/10/2026
- Settings: "Enable all / disable all" option for a group of switches (boolall type)

## 23.3.0 - 28/09/2026
- Tag selector

## 23.2.3 - 25/08/2026
- fetch_extrafield()

## 23.2.2 - 25/08/2026
- PHP8 fix

## 23.2.1 - 03/08/2026
- Force CSS for statuses

## 23.2.0 - 03/08/2026
- Ticket URL change

## 23.1.2 - 30/07/2026
- Fix for adding a file to the document zone (CSS fix)

## 23.1.1 - 21/07/2026
- PHP 8 warning fix

## 23.1.0 - 12/07/2026
- Added image import handling

## 23.0.3 - 09/07/2026
-  Fix #20: setup.lib.php warning if the picto is not defined

## 23.0.2 - 09/06/2026
- Added textarea2 type

## 23.0.1 - 14/05/2026
- Fix related to the BomPdf module

## 23.0.0 - 07/05/2026
- PHP 8 fix for SelectDate

## 22.0.2 - 17/04/2026
- Added 'picto' on 'titletab'

## 22.0.0 - 28/03/2026
- Alignment of NSINFO numbering versions
- Option: sep column merge (argument col = number of columns, title = Titre, class = 'center')

## 4.2.0 - 04/03/2026
- PHP 8 fix

## 4.1.3 - 06/02/2026
- Table settings Columns 1, 2 and 3
  - ('type' => 'tabdeb', 'td1'=>70, 'td2'=>15, 'td3'=>15)

## 4.1.2 - 03/02/2026
- Added a line-break option in the type=>sep settings

## 4.1.1 - 02/01/2026
- Added a unit display in the setting dimensions ('unit'=>'px')

## 4.1.0 - 21/12/2025
- Added a hidden value for the settings tables

## 4.0.9 - 18/12/2025
- Added a multiple selection option in a list

## 4.0.8 - 16/12/2025
- Date option in the settings

## 4.0.7 - 09/12/2025
- Added a translation

## 4.0.6 - 25/11/2025
- Added a date field in the settings

## 4.0.5 - 05/08/2025
- Added the framework version number to the incident report of other modules
- Added the framework version number to the "About" page of other modules

## 4.0.4 - 25/06/2025
- Bool3 fix (Token)

## 4.0.3 - 24/06/2025
- Added a bool type (bool3) to toggle a piece of information

## 4.0.2 - 15/06/2025
- GitHub integration

## 4.0.1 - 23/05/2025
- Dolibarr version check for the isModEnabled function

## 4.0.0 - 15/05/2025
- Creation of a settings page
- Options:
  - Show the module version (if possible)
  - Disable the search for module versions

- Added a feature allowing the GMAO module to access the admin part with a specific right

## 3.0.1 - 23/04/2025
- Added a textarea field for the settings

## 3.0.0 - 06/04/2025
- Updated the SARL info
- Changed the ChangeLog icon
- Changed the Support section
- Changed the About page (common to modules)

## 2.1.1
- Added backport feature

## 2.1.0
- PHP 8 update

## 2.0.15
- About fix for Factory

## 2.0.14
- ChangeLog and About customised per module

## 2.0.13
- PHP 8.2 fix

## 2.0.12
- Menu to enable or disable fields

## 2.0.11
- Added a modify button with a specific action ('type' => 'rec', 'btupdate'=>'btupdate')

## 2.0.10
- Added functions at admin level

## 2.0.9
- Integration of module-specific features

## 2.0.8
- CSS fix

## 2.0.7
- About tab change

## 2.0.6
- Additional product selection setting

## 2.0.5
- Warehouse setting

## 2.0.4
- Added mail handling function

## 2.0.3
--Added the dumpn, vardtest and var2d functions when the NSINFODEBBUG = 1 variable is set
dol_include_once('/nsinfo/lib/phpversif.lib.php');

## 2.0.2
- Added a contribution function to the About page, "NSINFOAboutDesc5"

## 2.0.1
- Added a "selliststring" list processed as a string

## 2.0.0
- Update for PHP 8

## 1.1.10
- Added an additional filter on the product list

## 1.1.9
- Added password field
- Changed the link to the documentation

## 1.1.8
- added the project list

## 1.1.7
- Removed the $conf->global calls

## 1.1.6
- Added a product selection

## 1.1.5
- Fix for list selection

## 1.1.4
- PHP 8 warning fix

## 1.1.3
- CSS integration

## 1.1.2
- Added a company selection

## 1.1.1
- Added a user selection

## 1.1.0
- PHP8

## 1.0.14
- Added warehouse selection

## 1.0.13
- Added a function to call constants

## 1.0.12
- Added a link in the Setup
- Colour management functions (setColorTxtDpp, setColorDrawDpp)

## 1.0.11
- Allows HTML in the translations of options

## 1.0.9
- CSRF fix for the ON/OFF option

## 1.0.8
- Added access to incidents from the "About" page

## 1.0.7
- Added version tracking linked to Dolistore
- Added ChangeLog

## 1.0.6
- Added DolEditor field types

## 1.0.3
- Added a list management function

## 1.0.2
- Library for formatting module settings

## 1.0.0
- Initial version
