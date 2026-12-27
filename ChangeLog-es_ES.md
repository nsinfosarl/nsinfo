# CHANGELOG NSINFO FOR [DOLIBARR ERP CRM](https://www.dolibarr.org)

## 24.1.5 - 27/12/2026
- Acciones masivas, estándar de los módulos NS INFO: barra `nsinfoMassBar()` flotante en la parte inferior de la pantalla en cuanto se marca una línea (número, menú, elección y confirmación, «Desmarcar todo»); casilla «Marcar todo» por tabla `nsinfoMassAll()`

## 24.1.4 - 27/12/2026
- Pestaña Acerca de: enlace a la tienda NSINFO (store.ns-info.fr) junto al Dolistore

## 24.1.3 - 24/12/2026
- Rendimiento: los CSS del framework ya no bloquean la sesión y permanecen en la caché del navegador. Después de la actualización, pulse Ctrl+F5 una vez.
- Página ChangeLog de los módulos multilingüe: el ChangeLog-<idioma>.md del módulo (ej. ChangeLog-de_DE.md) se muestra en el idioma del usuario; si no existe, se muestra ChangeLog.md
- ChangeLog y presentación de nsinfo traducidos al inglés, alemán, español e italiano
- Seguridad: el enlace de retorno de las páginas ChangeLog, Acerca de y Traducción ya solo acepta direcciones internas
- Copia de seguridad de los parámetros: los datos propios de un módulo (tablas) también se incluyen en el JSON cuando el módulo proporciona <module>CfgExportData() y <module>CfgImportData() (casilla «Incluir los datos del módulo» marcada por defecto, con el número de registros; si los datos no pueden guardarse, se cancela toda la importación)

## 24.1.1 - 11/12/2026
- Ajustes, tipo «shortcut»: el mensaje de rechazo de una combinación vuelve a mostrar la combinación escrita (%s conservado en los textos enviados al navegador)
- js/shortcut.js: cabecera de copyright completada

## 24.1.0 - 08/12/2026
- Ajustes: nuevo tipo «shortcut» (atajo de teclado): captura de la combinación, rechazo de las combinaciones usadas por el navegador, el sistema o Dolibarr (teclas de acceso), botón «Proponer» que guarda una combinación libre; js/shortcut.js (window.nsinfoShortcut.combo / match / refusal) reutilizable por los módulos; una captura en curso se cancela con un nuevo clic, con «Proponer», con un clic fuera del ajuste o con Esc
- Páginas ChangeLog y Acerca de de los módulos: descriptor encontrado sea cual sea la capitalización de su nombre de archivo (ej. modProjectPro.class.php)
- Páginas ChangeLog y Acerca de de los módulos: constantes leídas con getDolGlobalString() / getDolGlobalInt() y derecho de la GMAO con hasRight() (ya no hay acceso directo a $conf->global ni a $user->rights)
- Configuración > Módulos (Módulos/aplicaciones disponibles): logotipo del framework a la derecha de la barra de filtros, acceso rápido a los ajustes de NSINFO - Framework (hook adminmodules)
- Ajustes: dos opciones para los correos electrónicos, «adjuntar al mensaje las imágenes pegadas en el texto» (firmas con logotipo pegado: ya no aparece el cuadrado con cruz roja en Outlook) y «adjuntar al mensaje las imágenes de los medios»; activan las constantes de Dolibarr MAIN_MAIL_ADD_INLINE_IMAGES_IF_DATA y MAIN_MAIL_ADD_INLINE_IMAGES_IF_IN_MEDIAS
- Código: comentarios traducidos al francés, cabecera de css/nsinfostatus.css.php corregida

## 24.0.12 - 04/12/2026
- Página Acerca de del módulo GMAO: la mención «Con la participación de Régis Pailhes (ADEO EXPO)» vuelve a mostrarse con las versiones antiguas de GMAO (texto proporcionado por NSINFO en los cinco idiomas)
- Tiempo de carga: versión de Font Awesome de Dolibarr leída una sola vez por página (nsinfoDolibarrFontAwesomeVersion, llamada por cada icono desde nsinfoFaIcon), en lugar de leer la carpeta del tema en cada icono
- Código y archivos de idioma: comentarios traducidos al francés

## 24.0.10 - 01/12/2026
- Módulos NSINFO (pestaña «Activados»): un clic en el nombre del módulo o en la nueva columna «Ajustes» abre la página de ajustes del módulo en una pestaña nueva
- Idiomas: mensaje «parámetro(s) restablecido(s) a cero» de la copia de seguridad de los parámetros traducido al alemán, español e italiano (clave NsinfoCfgReset)
- Código y archivos de idioma: comentarios traducidos al francés, cabeceras de archivos corregidas (nombre de archivo y módulo)

## 24.0.7 - 25/11/2026
- Código: comentarios traducidos al francés

## 24.0.6 - 24/11/2026
- Nueva pestaña «Módulos NS INFO» en los ajustes de nsinfo: lista de los módulos NS INFO instalados (icono, nombre, carpeta, versión, estado), activación / desactivación de cada módulo, recarga (desactivar y luego reactivar, ajustes conservados) de un módulo o de todos los módulos activos con un solo clic («Recargar los módulos activos»: los módulos desactivados no se tocan), en dos subpestañas verticales: módulos activados y módulos desactivados (un módulo activado o desactivado pasa a la otra subpestaña), activación de los módulos desactivados con un solo clic
- Módulos NS INFO: fechas de última instalación (activación, desde esta pestaña o desde la lista de módulos de Dolibarr), de última actualización (cambio de versión registrado) y de última reactivación (recarga) de cada módulo, guardadas en la nueva tabla llx_nsinfo_modhistory (objeto ModuleBuilder Modhistory); listas con el formato de las listas de Dolibarr: fila de búsqueda (nombre, carpeta o descripción; versión), columnas ordenables (módulo, versión, fechas), carpeta y descripción bajo el nombre del módulo
- Administración: iconos de Font Awesome 7 en color (pestañas Ajustes / ChangeLog / Acerca de nsinfo, subpestañas de la traducción y de la copia de seguridad de los parámetros, icono ↺ de restablecimiento por defecto de todos los módulos, enlaces de los servicios de traducción), en lugar de iconos grises o de Font Awesome de Dolibarr
- Logotipo del módulo: insignia en rojo (disco rojo, piezas de puzzle sin cambios) en lugar de morado
- Nombre del módulo en la lista de módulos: «NSINFO - Framework» (en lugar de «Nsinfo»), en los cinco idiomas
- Comentarios del código traducidos al francés (selector de período, medios, plantilla ODT)

## 24.0.5 - 24/11/2026
- Nueva función `nsinfoCanSetup($module)`: acceso a los ajustes de un módulo para un administrador o un usuario con el derecho `setup` / `write` del módulo; las pestañas compartidas ChangeLog, Acerca de y Copia de seguridad de los parámetros la usan (la Traducción automática sigue reservada a los administradores: toca las claves de API comunes a todos los módulos); nombre del módulo filtrado en ChangeLog y Acerca de antes de incluir sus archivos (así un módulo puede abrir sus ajustes sin los derechos de administrador de Dolibarr)
- Comentarios del código todavía en inglés traducidos al francés (incluidas las páginas Acerca de, ChangeLog, Traducción, plantillas de documentos, galería de medios)

## 24.0.2 - 22/11/2026
- Nueva función `nsinfoIsPwaApp()`: verdadera cuando la página se muestra en la aplicación instalable del módulo nspwadolibarr (marca `nspwa_app` puesta por su script, o página de apertura de la aplicación marcada `nspwa=1`); los módulos NS INFO la usan para desactivar sus funciones de escritorio dentro de la aplicación sin estar desactivados
- Iconos Font Awesome 7: espacio entre el icono y el texto cuando se indica la clase `paddingright` o `pictofixedwidth` (pestañas de los ajustes)
- Comentarios del código traducidos al francés

## 24.0.0 - 17/11/2026
- Font Awesome Free 7.3.1 (gratuito) incluido en el framework (`fontawesome/`, licencia incluida) y utilizable por todos los módulos: clases con prefijo `nsfa` (ej. `<i class="nsfa nsfa-solid nsfa-table-list">`), fuente llamada «NS Font Awesome 7», por lo tanto sin conflicto con el Font Awesome 5.15 de Dolibarr (sus iconos no cambian). Lo carga `css/nsfa.css.php` solo si el Font Awesome de Dolibarr es anterior a la 7 (`nsinfoFontAwesomeLoaded()`, `nsinfoDolibarrFontAwesomeVersion()`); `nsinfoFaIcon($nom, $couleur, $style, $classes)` devuelve las clases `nsfa-*`, o las clases `fa-*` de Dolibarr cuando ya incluye la 7. Desactive y reactive el módulo para declarar la hoja de estilo
- Acerca de (de nsinfo y de todos los módulos NS INFO): línea «Tienda» con el enlace pulsable https://store.ns-info.fr, con los colores de la tienda (morado #5A2D82), bajo el enlace a la documentación Wiki (5 idiomas)

## 23.9.11 - 16/11/2026
- README: duración de la garantía permanente (retomada por el archivo de importación de la documentación y por toolsdolistore)
- Documentación: secciones valores por defecto de los ajustes, copia de seguridad de los parámetros, traducción automática e importación de código HTML

## 23.9.10 - 15/11/2026
- Biblioteca (`lib/nsinfo.lib.php`): funciones genéricas para dar a un usuario existente los derechos que necesita un módulo: `nsinfoRightId()`, `nsinfoRightsState()` (estado de cada derecho) y `nsinfoGiveRights()` (añade los derechos que faltan, señala aquellos cuyo módulo no está activado)

## 23.9.9 - 12/11/2026
- Subpestañas verticales: el icono ↺ de una subpestaña cuyos ajustes no están en su valor por defecto es pulsable (`nsinfoSectionResetFlag()`, acción `nsinforesetsection` de `nsinfoAction()`): un clic devuelve por defecto los ajustes de esa subpestaña; se transmite la lista de ajustes de la subpestaña (secciones que no son bloques `titletab`); lo retoman nssubtotal, nsfreeline, nsexportlist, transuserplus y nstranslate

## 23.9.8 - 10/11/2026
- Traducción automática (admin/trad_module.php): las subpestañas «API de traducción» y «Campos traducidos» son verticales (lista a la izquierda, contenido a la derecha), como los demás ajustes de los módulos

## 23.9.7 - 10/11/2026
- Ajustes (enrauto): un campo de tipo fecha (selDate, calendario de Dolibarr) también se guarda al elegir el día en el calendario (jQuery UI no envía un evento «change» cuando el calendario tiene una función onSelect: se intercepta dpChangeDay()); el enlace «Ahora» del campo de fecha también guarda; la escritura de la fecha con el teclado se sigue guardando al cambiar

## 23.9.6 - 10/11/2026
- Traducción automática de un texto HTML con un proveedor que solo traduce texto simple (MyMemory, Lingva): se conserva el marcado (negrita, listas, enlaces, colores), solo se traducen los textos entre las etiquetas, uno a uno, y se devuelven a su sitio (nsinfoTradHtmlNodes())

## 23.9.5 - 09/11/2026
- Calendario de período / de día (rangePicker.js): las fechas también se pueden escribir con el teclado en campos situados arriba del calendario (28/02/2026, 28.2.26, 280226 o 28/02 para el año en curso, según el orden día / mes / año del idioma; año de dos cifras: 20xx hasta 20 años en el futuro, si no 19xx, así 10/05/75 da 1975); Intro o la salida del campo lee la fecha, Intro sobre un período completo lo aplica, una fecha no válida se marca en rojo; el primer campo está listo para escribir al abrir (no en el teléfono)
- Ajustes distintos del valor por defecto: un ajuste de texto, número, color o lista sin valor guardado está en su valor por defecto (mostrado y usado): ya no hay aviso ni icono ↺ para él
- Traducción automática: lista de los idiomas del proveedor elegido (nsinfoTradLanguages(): pedida a su API, DeepL, Google, Azure, LibreTranslate, Lingva; conservada un día, alternativa con los 5 idiomas); nsinfoTradTranslate() y ajax/translate.php aceptan un código de idioma del proveedor (fr, pt-BR, EN-US…) además del índice 1 a 5
- Traducción automática (ajax/translate.php): cuando el módulo nstranslate (Traducción a petición) está activado, solo los usuarios con su derecho «Usar la traducción a petición» pueden traducir (sin este módulo, comportamiento sin cambios)
- Ajustes: señal «ajustes distintos del valor por defecto» en toda página de administración: nsinfoIsDefault(), nsinfoDefaultsBySection() y nsinfoDefaultsNotice() (número de ajustes modificados + enlace ↺ «Restablecer todo por defecto», acción nsinforesetall de nsinfoAction()); textos en los 5 idiomas
- Copia de seguridad de los parámetros: al importar, los parámetros del módulo que no estén en el archivo se restablecen a cero (constante eliminada, el módulo retoma su valor por defecto); las contraseñas, claves y tokens se conservan si el archivo se hizo sin ellos (la exportación indica si contiene alguno); los marcadores de primera activación se conservan

## 23.9.4 - 09/11/2026
- nsinfoSetup() (enrauto): el botón «Modificar» se oculta en los formularios de guardado automático; el botón «Valor por defecto» también se oculta, el icono ↺ delante del ajuste lo sustituye; el mensaje «Guardado» ya no aparece en la página siguiente tras un guardado automático (los errores siguen señalándose)

## 23.9.3 - 09/11/2026
- Pestañas de las páginas de administración de los módulos (css/nsinfo.css.php): línea sobrante eliminada bajo las pestañas y bajo las subpestañas (el marco siguiente ya no tiene borde superior); afecta a todas las páginas con pestañas ChangeLog / Acerca de de los módulos NS INFO

## 23.9.2 - 07/11/2026
- Traducción automática (trad_module.php): ajustes independientes por módulo o comunes a todos (elección en la página); un módulo puede imponer uno u otro con una función <module>TradScope() que devuelve 'global' o 'module' (la página muestra entonces el ámbito sin elección); la lista de campos con el icono es siempre propia del módulo; <module>TradPositionForced() impone la posición del icono (nota mostrada en lugar de la elección); textos en los 5 idiomas
- Copia de seguridad de los parámetros de un módulo: página genérica admin/config_module.php?namemodule=<module>, según el principio de changelog_module.php y trad_module.php (código de pestaña «configmodule», añadida por cada módulo en su AdminPrepareHead); exportación a un archivo JSON llamado <module>_parametres_<société>_<date>.json (formato «nsinfo-module-config») de las constantes del módulo elegidas en una lista, contraseñas / claves / tokens excluidos salvo que se marque la casilla; importación por arrastrar y soltar o texto pegado en otro Dolibarr (solo se aceptan las constantes del módulo, se exige token, se rechaza un archivo de otro módulo); el detalle de las constantes solo se muestra si se marca «Mostrar el detalle» (si no, resumen y exportación de todo salvo los datos sensibles); la pestaña se sitúa siempre justo antes de «ChangeLog»; textos en los 5 idiomas

## 23.9.1 - 06/11/2026
- nsinfoSetup(): los pictos «Restablecer por defecto» aparecen y desaparecen al instante tras cada cambio (interruptor o campo), sin recargar la página
- nsinfoSetup(): un icono ↺ «Restablecer por defecto» delante de cada ajuste que declara un valor por defecto (clave «default»), visible solo si el valor es distinto; el tipo «resetdefault» restablece los valores por defecto declarados
- nsinfoSetup(): nuevo tipo «resetdefault» (lista de constantes en «keys», botón «Restablecer por defecto» con confirmación, elimina las constantes para volver a los valores por defecto del módulo; tratamiento en nsinfoAction, token obligatorio)

## 23.9.0 - 05/11/2026
- Traducción automática compartida por los módulos NS INFO: biblioteca lib/autotrad.lib.php (DeepL API Free / Pro, Google Cloud Translation, Microsoft Azure Translator, LibreTranslate, MyMemory, Lingva Translate; funciones nsinfoTradTranslate(), nsinfoTradActiveProvider(), nsinfoTradLangIndex()) y ajax/translate.php (texto, idioma de llegada, HTML o no; idioma de origen = idioma del usuario)
- Página de ajustes admin/trad_module.php?namemodule=<module>, según el principio de changelog_module.php: elección de la API en una lista, ajustes útiles para cada una (constantes NSINFO_TRAD_*), condiciones de funcionamiento y prueba; no se muestra en el módulo nsinfo, cada módulo añade la pestaña en su AdminPrepareHead (código de pestaña «trad»)
- Traducción automática: color del icono ajustable en la página de administración (verde por defecto, NSINFO_TRAD_COLOR, botón para volver al verde)
- Traducción automática: el icono solo aparece en los campos marcados, en una subpestaña «Campos con el icono» de la página de administración (la otra subpestaña «API y visualización» conserva la API, el ámbito, la posición y el color; lista proporcionada por el módulo con la función <module>TradFields(), constante NSINFO_TRAD_FIELDS, ningún campo por defecto; funciones nsinfoTradFields() / nsinfoTradFieldEnabled())
- Importación de código HTML por arrastrar y soltar (lib/htmlimport.lib.php, 5 idiomas): nsinfoHtmlDropZone($champ) (zona sobre un campo HTML, sustitución tras confirmación), nsinfoHtmlImportDialog() (botón y ventana de carga de un archivo) y nsinfoHtmlToStored() (formato de almacenamiento de un código HTML escrito como texto), utilizables por todos los módulos
- Traducción automática: ajustes comunes a todos los módulos (Dolibarr) o propios de un módulo, a elegir en la página de administración (opción «Ámbito de los ajustes», constantes NSINFO_TRAD_SCOPE_<MODULE> y NSINFO_TRAD_<MODULE>_*); un módulo que llama hace nsinfoTradContext('<module>') antes de usar la biblioteca (ajax/translate.php acepta el parámetro module)
- Traducción automática: el botón «Traducir» se convierte en un simple icono (fa-language) junto al campo, presente solo cuando hay una API configurada; su posición se ajusta en la página de administración (a la derecha del campo, o dentro del campo arriba / abajo a la derecha: NSINFO_TRAD_POSITION); funciones nsinfoTradWrapOpen() / nsinfoTradPictoHtml() / nsinfoTradCss() para los demás módulos
- Traducción automática: textos de la pestaña traducidos en los 5 idiomas (fr, en, de, it, es), enlaces a la creación de cuenta / de clave de API de cada servicio (abiertos en una pestaña nueva)

## 23.8.10 - 04/11/2026
- Ajustes (nsinfoSetup), tipo «color»: el selector muestra el valor por defecto ('default') mientras no haya ningún color guardado
- Ajustes (nsinfoSetup), tipo «bool»: opción 'picto' para mostrar un icono delante de la etiqueta
- Diseño con pestañas verticales (lista a la izquierda, contenido a la derecha): nsinfoVerticalTabsStart() / nsinfoVerticalTabsEnd(), misma matriz de pestañas que dol_get_fiche_head

## 23.8.9 - 04/11/2026
- Ajustes (nsinfoSetup), tipo «warehouse» en selección simple: icono de stock delante de la lista, como en la selección múltiple
- Calendario de período: opción exclusiva (el último día es el día de regreso: del 4 al 6 = 2 días, un día como mínimo) para el número de días mostrado, usada por el préstamo de digipickupreturn

## 23.8.8 - 03/11/2026
- Ajustes (nsinfoSetup), tipo «warehouse»: selección simple o múltiple (opción 'multiple' => 1, identificadores separados por comas, como la categoría múltiple), guardada en cada cambio; la lista desplegable simple se muestra sin la flecha de la derecha, como la selección múltiple, incluso en la primera fila de la tabla (la clase se pone en un contenedor: el formulario de la primera fila, anidado en el de la tabla, lo ignora el navegador); el botón «Actualizar» se retira (ya no servía para nada) y el botón + añade el almacén creado a la selección (nueva acción multiadd de nsinfoAction, almacén de la entidad verificado)

## 23.8.7 - 02/11/2026
- Corrección (opción «Insignias de estado» NSINFO_CSSSTATUS): las píldoras de estado mostradas solas (modo icono, por ejemplo la columna «Estado» de los objetos vinculados de un pedido o una factura) estaban ocultas por la hoja de estilo (marcadores fa-statutX en display: none); ahora se muestran como píldora del color del estado, y siguen ocultas cuando acompañan a una etiqueta o a una referencia (insignia llevada por la etiqueta)

## 23.8.6 - 30/10/2026
- Pestañas de administración de todos los módulos NS INFO (barra que contiene la pestaña ChangeLog): misma presentación que las subpestañas (esquina superior redondeada, fondo suave al pasar el ratón y en la pestaña activa en negrita, línea de color bajo la pestaña activa), por nsinfo.css.php; subpestañas disponibles para todos los módulos (clases .nsinfo-subtabs / .nsinfo-subtab, .active)

## 23.8.5 - 30/10/2026
- Nuevo: reloj para elegir una hora al estilo de Android (js/modules/timePicker.js, función PHP nsinfoTimePickerLoad(), función JavaScript nsinfoTimePicker()): la hora en la esfera (anillo exterior del 1 al 12, anillo interior del 13 al 00), luego los minutos, con el ratón o el dedo (pulsar, arrastrar, soltar), botones Ahora / Borrar / Cancelar / OK, hoja en la parte inferior de la pantalla en el móvil, sin biblioteca; estilos en nsinfo.css.php (.nsinfo-clock)
- Calendario: opción `single: true` de nsinfoRangePicker() para elegir un solo día (un mes, un clic, inicio = fin), para los campos de una sola fecha

## 23.8.4 - 29/10/2026
- Ajustes: el tipo text de nsinfoSetup() precarga el valor por defecto (`default`, si es un texto) mientras no se haya guardado nada
- Ajustes: el tipo sellist de nsinfoSetup() acepta `addurl` (y `addtitle`): botón + al final de la lista de selección para crear un nuevo elemento
- Ajustes: campo de tipo color de nsinfoSetup() con selector de color nativo moderno (en lugar del selector de Dolibarr con código hexadecimal), guardado en cuanto se elige el color
- Ajustes: nsinfoSetup() guarda automáticamente todos los campos de ajuste al cambiarlos (texto, número, color, áreas de texto, listas, fechas), sin recargar la página (al cambiar el campo, al pulsar Actualizar o con la tecla Intro), con una marca verde al final del campo modificado una vez guardado (visible 1 segundo) (cruz roja en caso de error), para todos los módulos

## 23.8.3 - 29/10/2026
- Seguridad: nsinfoAction() exige el token de seguridad para las acciones GET que modifican una constante (activar / desactivar, set_*, del_*, reset, settxt…); los enlaces de los interruptores de los ajustes (ficha, campos visible / obligatorio) llevan ahora el token; un enlace sin token (módulos que aún no lo llevan) sigue aceptado solo si procede de una página del mismo sitio (cabecera Referer); la acción listsel sigue aceptada sin token (retorno de la creación de una ficha desde el botón «+»)

## 23.8.2 - 27/10/2026
- Nuevo: calendario de rango entre dos fechas (js/modules/rangePicker.js, función PHP nsinfoRangePickerLoad(), función JavaScript nsinfoRangePicker()): selección con el ratón o el dedo arrastrando de un día a otro (el rango da los límites inicio y fin) o un clic en el primer día y otro en el último, dos meses uno al lado del otro, días no laborables en gris, número de días, hoja en la parte inferior de la pantalla en el móvil, sin biblioteca; estilos en nsinfo.css.php (.nsinfo-cal, .nsinfo-period-chip)

## 23.8.1 - 26/10/2026
- Ajustes, tipo warehouse: el almacén creado con el botón « + » vuelve seleccionado y guardado en los ajustes (retorno de la ficha del almacén con la acción listsel)

## 23.8.0 - 24/10/2026
- Nuevo: carpeta backport/ para los módulos NS INFO construidos con el ModuleBuilder de Dolibarr 23: funciones getDolDefaultContextPage(), dolBuildUrl() y getCallerInfoString() tomadas de Dolibarr 23.0.4, cargadas solo si Dolibarr es anterior a la 23; el módulo la incluye con dol_include_once('/nsinfo/backport/backport.inc.php') (compatibilidad de estos módulos desde Dolibarr 20)
- Menú reducible: nsinfoMenuMinimize($mainmenu, 0, …) calcula por sí misma la posición de la entrada «Contraer el menú» (nueva función nsinfoMenuMinimizePosition()): después de las entradas del módulo, estable de una activación a otra y sin colisión con la entrada de otro módulo (Saturne…); corrige «Menu entry (all,2012,) already exists» al activar; una posición dada por el módulo sigue utilizándose

## 23.7.2 - 22/10/2026
- Ajustes, tipo link: opción 'row' => 1 para mostrar el enlace en una fila de la tabla (etiqueta con información emergente 'Tooltip', texto 'linklabel', icono 'picto', 'col', 'sametab' para abrir en la misma pestaña); sin 'row', la visualización no cambia
- Ajustes, tipo seltags (categoría): valor guardado (acciones listsel, o multilistsel con 'multiple' => 1) y preseleccionado, lista simple por defecto, botón « + » para crear una categoría del tipo ('typtag') y volver luego a los ajustes (derecho de crear categorías)

## 23.7.1 - 22/10/2026
- Ajustes: títulos de columna «Parámetro» / «Valor» en negrita (css/nsinfo.css.php)
- Ajustes: nueva clase «nssep» para el tipo sep ('class' => 'nssep'): separador bien visible, línea morada encima, fondo suave, texto morado en negrita
- Corrección: ajustes, etiqueta </td> sobrante en los tipos bool, bool3 y rec (HTML de la tabla)

## 23.7.0 - 11/10/2026
- Nuevo: zona de carga de archivos nsinfoDropZone() (lib/nsinfo.lib.php, js/modules/dropZone.js): arrastrar y soltar o clic, envío inmediato por formulario; etiquetas en los 5 idiomas
- Nuevo ajuste «Menú contraído: mostrar las entradas de los menús desplegables»: en menú contraído, los iconos de las entradas de los grupos siguen mostrándose (desactivado: solo las entradas principales)
- Menú contraído a sus iconos: entradas de la misma anchura, centradas en el menú, icono en el centro (css/nsinfo.css.php)
- Nuevo: grupos de menús desplegables, funciones nsinfoMenuGroupParent() y nsinfoMenuGroupChild() (lib/nsinfo.lib.php) que hay que añadir al « prefix » de las entradas del menú izquierdo: las entradas de un grupo se ordenan, con sus submenús, bajo la entrada padre, que recibe una flecha para desplegar / plegar con sus propios submenús (una entrada padre sola hace desplegables sus submenús; opción para mostrar el grupo bajo el bloque de la entrada padre en lugar de dentro); elección guardada en el navegador, abierto de oficio en una página del grupo; oculto cuando el menú está reducido a sus iconos, solo permanecen las entradas principales (js/modules/menu.js, css/nsinfo.css.php)

## 23.6.0 - 11/10/2026
- Nueva función nsinfoMenuMinimize() (lib/nsinfo.lib.php) y script js/modules/menu.js: entrada de menú «Contraer el menú» para los módulos, que reduce el menú izquierdo a sus iconos o lo restablece, elección guardada en el navegador (misma técnica que el módulo Saturne); etiquetas en los 5 idiomas; reactivar el módulo para cargar el script; en modo reducido, los submenús (sin icono) y los separadores se ocultan y los bloques se estrechan, sin espaciado vertical

## 23.5.1 - 11/10/2026
- Corrección: ajustes, la etiqueta de fin de fila de la tabla se imprimía dos veces (tipos sep, tabdeb, tabdeb2) o sin fila abierta (tabfin, hidden, titletab, titletabdesc, link)
- Corrección: ajustes, tipos selectsocid y seluser, opciones typecompany y showempty ignoradas (variable $desk en lugar de $desc)
- Idioma francés: cabecera de licencia del archivo object.lang; «statut» en lugar de «status»

## 23.5.0 - 10/10/2026
- Nuevo: traducciones alemana, italiana y española; traducción inglesa completada (archivo object.lang, textos del módulo y de la página Acerca de en lugar de los textos de ejemplo); título de la portada del módulo (NsinfoArea) traducido
- Corrección: ajustes, tipo boolall («Activar todo / desactivar todo»), etiqueta de fin de fila de la tabla impresa dos veces

## 23.4.0 - 04/10/2026
- Nuevo logotipo del módulo (bola NS INFO + piezas de puzzle), también delante de las pestañas Ajustes, ChangeLog y Acerca de

## 23.3.1 - 01/10/2026
- Ajustes: opción «Activar todo / desactivar todo» para un grupo de interruptores (tipo boolall)

## 23.3.0 - 28/09/2026
- Selector de etiquetas

## 23.2.3 - 25/08/2026
- fetch_extrafield()

## 23.2.2 - 25/08/2026
- Corrección PHP8

## 23.2.1 - 03/08/2026
- Forzar el CSS para los estados

## 23.2.0 - 03/08/2026
- Cambio de URL de Ticket

## 23.1.2 - 30/07/2026
- Corrección al añadir un archivo a la zona de documentos (corrección de CSS)

## 23.1.1 - 21/07/2026
- Corrección de aviso PHP 8

## 23.1.0 - 12/07/2026
- Añadida la gestión de importación de imágenes

## 23.0.3 - 09/07/2026
- Corrección #20: aviso de setup.lib.php si el icono no está definido

## 23.0.2 - 09/06/2026
- Añadido tipo textarea2

## 23.0.1 - 14/05/2026
- Corrección relacionada con el módulo BomPdf

## 23.0.0 - 07/05/2026
- Php8 Corrección SelectDate

## 22.0.2 - 17/04/2026
- Añadido 'picto' en 'titletab'

## 22.0.0 - 28/03/2026
- Alineación de las versiones de numeración NSINFO
- Opción: sep fusión de columnas (argumento col = número de columnas, title = Título, class = 'center')

## 4.2.0 - 04/03/2026
- Corrección PHP 8

## 4.1.3 - 06/02/2026
- Ajuste de las tablas Columnas 1, 2 y 3
  - ('type' => 'tabdeb', 'td1'=>70, 'td2'=>15, 'td3'=>15)

## 4.1.2 - 03/02/2026
- Añadida una opción de salto de línea en la configuración type=>sep

## 4.1.1 - 02/01/2026
- Añadida una visualización de unidad en las dimensiones de configuración ('unit'=>'px')

## 4.1.0 - 21/12/2025
- Añadido un valor hidden para las tablas de parámetros

## 4.0.9 - 18/12/2025
- Añadida una opción de selección múltiple en una lista

## 4.0.8 - 16/12/2025
- Opción de fecha en los ajustes

## 4.0.7 - 09/12/2025
- Añadida una traducción

## 4.0.6 - 25/11/2025
- Añadido un campo de fecha en los ajustes

## 4.0.5 - 05/08/2025
- Añadido el número de versión del Framework en la declaración de incidencias de los demás módulos
- Añadido el número de versión del Framework en la página "Acerca de" de los demás módulos

## 4.0.4 - 25/06/2025
- Corrección Bool3 (Token)

## 4.0.3 - 24/06/2025
- Añadido un tipo bool (bool3) que permite conmutar una información

## 4.0.2 - 15/06/2025
- Integración con GitHub

## 4.0.1 - 23/05/2025
- Verificación de la versión de Dolibarr para la función isModEnabled

## 4.0.0 - 15/05/2025
- Creación de ajustes
- Opciones:
  - Mostrar la versión del módulo visible (si es posible)
  - Desactivar la búsqueda de la versión de los módulos

- Añadida una funcionalidad que permite al módulo GMAO acceder a la parte de administración con un derecho particular

## 3.0.1 - 23/04/2025
- Añadido un campo textarea para los ajustes

## 3.0.0 - 06/04/2025
- Actualización de la información de la SARL
- Cambio del icono del ChangeLog
- Modificación de la parte de Soporte
- Modificación del Acerca de (página común de los módulos)

## 2.1.1
- Añadida la retrocompatibilidad de funcionalidades

## 2.1.0
- Actualización a PHP 8

## 2.0.15
- Corrección de Acerca de para Factory

## 2.0.14
- Personalización de ChangeLog y Acerca de según el módulo

## 2.0.13
- Corrección Php8.2

## 2.0.12
- Menú que permite activar o no algunos campos

## 2.0.11
- Añadido botón modificar con acción específica ('type' => 'rec', 'btupdate'=>'btupdate')

## 2.0.10
- Añadida una función a nivel de administración

## 2.0.9
- Integración de los módulos específicos

## 2.0.8
- Corrección de CSS

## 2.0.7
- Modificación de la pestaña Acerca de

## 2.0.6
- Ajuste adicional de selección de producto

## 2.0.5
- Ajuste de almacén

## 2.0.4
- Añadida una función de gestión de correo

## 2.0.3
-Añadidas las funciones de dumpn, vardtest y var2d si la variable NSINFODEBBUG = 1
dol_include_once('/nsinfo/lib/phpversif.lib.php');

## 2.0.2
- Añadida una función de participación en Acerca de "NSINFOAboutDesc5"

## 2.0.1
- Añadida una lista "selliststring" tratada como cadena

## 2.0.0
- Actualización para Php8

## 1.1.10
- Añadido un filtro complementario en la lista de productos

## 1.1.9
- Añadido campo password
- Modificación del enlace a la documentación

## 1.1.8
- añadida la lista de proyectos

## 1.1.7
- Eliminación de las llamadas $conf->global

## 1.1.6
- Añadida una selección de producto

## 1.1.5
- Corrección de la selección por lista

## 1.1.4
- Corrección de aviso PHP 8

## 1.1.3
- Integración de CSS

## 1.1.2
- Añadida una selección de empresa

## 1.1.1
- Añadida una selección de usuario

## 1.1.0
- PHP8

## 1.0.14
- Añadida la selección de un almacén

## 1.0.13
- Añadida una función de llamada a las constantes

## 1.0.12
- Añadido enlace en el Setup
- Función de gestión de colores (setColorTxtDpp, setColorDrawDpp)

## 1.0.11
- Permite poner HTML en las traducciones de las opciones

## 1.0.9
- Corrección CSRF Opción ON/OFF

## 1.0.8
- Añadido el acceso a las incidencias desde la página "Acerca de"

## 1.0.7
- Añadido el seguimiento de versión vinculado a Dolistore
- Añadido ChangeLog

## 1.0.6
- Añadidos campos de tipo DolEditor

## 1.0.3
- Añadida una función de gestión de listas

## 1.0.2
- biblioteca de formato de los ajustes de módulo

## 1.0.0
- Versión inicial
