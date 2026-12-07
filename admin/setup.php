<?php
/* Copyright (C) 2004-2017 Laurent Destailleur  <eldy@users.sourceforge.net>
 * Copyright (C) 2023 Nicolas Silobre <nsilobre@ns-info.fr>
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program.  If not, see <https://www.gnu.org/licenses/>.
 */

/**
 * \file    nsinfo/admin/setup.php
 * \ingroup nsinfo
 * \brief   Page de configuration de Nsinfo.
 */

// Charger l'environnement Dolibarr
$res = 0;
// Essaie main.inc.php dans la racine web connue, définie dans CONTEXT_DOCUMENT_ROOT (pas toujours définie)
if (!$res && !empty($_SERVER["CONTEXT_DOCUMENT_ROOT"])) $res = @include $_SERVER["CONTEXT_DOCUMENT_ROOT"]."/main.inc.php";
// Essaie main.inc.php dans la racine web détectée à partir de SCRIPT_FILENAME
$tmp = empty($_SERVER['SCRIPT_FILENAME']) ? '' : $_SERVER['SCRIPT_FILENAME']; $tmp2 = realpath(__FILE__); $i = strlen($tmp) - 1; $j = strlen($tmp2) - 1;
while ($i > 0 && $j > 0 && isset($tmp[$i]) && isset($tmp2[$j]) && $tmp[$i] == $tmp2[$j]) { $i--; $j--; }
if (!$res && $i > 0 && file_exists(substr($tmp, 0, ($i + 1))."/main.inc.php")) $res = @include substr($tmp, 0, ($i + 1))."/main.inc.php";
if (!$res && $i > 0 && file_exists(dirname(substr($tmp, 0, ($i + 1)))."/main.inc.php")) $res = @include dirname(substr($tmp, 0, ($i + 1)))."/main.inc.php";
// Essayer main.inc.php avec un chemin relatif
if (!$res && file_exists("../../main.inc.php")) $res = @include "../../main.inc.php";
if (!$res && file_exists("../../../main.inc.php")) $res = @include "../../../main.inc.php";
if (!$res) die("Include of main fails");

global $langs, $user, $conf, $db;


// Bibliothèques
require_once DOL_DOCUMENT_ROOT.'/core/lib/admin.lib.php';
require_once DOL_DOCUMENT_ROOT.'/core/lib/files.lib.php';
include_once DOL_DOCUMENT_ROOT.'/core/lib/functions2.lib.php';
require_once DOL_DOCUMENT_ROOT.'/core/lib/pdf.lib.php';
require_once DOL_DOCUMENT_ROOT.'/core/class/html.formother.class.php';
require_once DOL_DOCUMENT_ROOT.'/core/class/html.form.class.php';
require_once DOL_DOCUMENT_ROOT.'/core/class/html.formfile.class.php';
require_once DOL_DOCUMENT_ROOT.'/core/class/html.formother.class.php';
require_once DOL_DOCUMENT_ROOT.'/core/lib/date.lib.php';
dol_include_once('/nsinfo/lib/nsinfo.lib.php');
dol_include_once('/nsinfo/lib/setup.lib.php');


// Traductions
$langs->loadLangs(array("admin", "nsinfo@nsinfo"));

// Contrôle d'accès
$permissiontoread=$user->admin;
nsinfo_check_access($permissiontoread);

// Paramètres
$action = GETPOST('action', 'alpha');
$backtopage = GETPOST('backtopage', 'alpha');
$var = GETPOST('var', 'alpha');
$vartxt = GETPOST('vartxt', 'alpha');
$value = GETPOST($var, 'alpha');
$valuetxt = GETPOST($vartxt, 'alpha');
$varcolor = GETPOST('varcolor', 'alpha');
$varround = GETPOST('varround', 'alpha');
$value = GETPOST('value', 'alpha');
$varlist = GETPOST('varlst', 'alpha');

$arrayofparameters = array(
//	'GMAO_GENERAL1'					=> array('type' => 'titletab', 'title' => 'GMAO_COLORBT'),
	'TABDEB' 						=> array('type' => 'tabdeb'),
	'NSINFO_VERSIONMODULE'			=> array('type' => 'bool'),
	'NSINFO_LASTVERSION'			=> array('type' => 'bool'),
	'NSINFO_CSSSTATUS'			=> array('type' => 'bool'),
	'NSINFO_MENUMINIMIZED_SUBMENU'	=> array('type' => 'bool'),
	// Constantes de Dolibarr : images des courriels jointes au message (cid) au lieu d'être laissées dans le texte (Outlook)
	'MAIN_MAIL_ADD_INLINE_IMAGES_IF_DATA'		=> array('type' => 'bool', 'Tooltip' => 1),
	'MAIN_MAIL_ADD_INLINE_IMAGES_IF_IN_MEDIAS'	=> array('type' => 'bool', 'Tooltip' => 1),
	'TABFIN1' 						=> array('type' => 'tabfin'),

);

//$arrayofparameters=array_merge($arrayofparameters1, $arrayofparameters2, $arrayofparameters3);

$error = 0;
$setupnotempty = 0;
$defaultvalue = '';
$defaultvalue = $arrayofparameters[$var]['default'] ?? null;
/*
 * Actions
 */

if ((float) DOL_VERSION >= 6) include DOL_DOCUMENT_ROOT.'/core/actions_setmoduleoptions.inc.php';

nsinfoAction($action, $var, $value, $vartxt, $varround, $valuetxt, $defaultvalue, $varcolor, $varlist);

if (empty($action) || $action == 'rec') {
	if (getDolGlobalString('NSINFO_LASTVERSION')) dolibarr_set_const($db, 'CHECKLASTVERSION_EXTERNALMODULE',0,'chaine', 1,'', $conf->entity);
	else dolibarr_del_const($db, 'CHECKLASTVERSION_EXTERNALMODULE', $conf->entity);
}

/*
 * Affichage
 */
$formother = new FormOther($db);
$form = new Form($db);

$help_url = '';
$page_name = "NsinfoSetupPage";
$namemodule="nsinfo";
$module=$langs->trans("Module".ucfirst("{$namemodule}")."Name");

//$page_name = $module . " - ".$langs->trans("About");

llxHeader('', $langs->trans($page_name), $help_url);

// Sous-en-tête
$linkback = '<a href="'.($backtopage ? $backtopage : DOL_URL_ROOT.'/admin/modules.php?restore_lastsearch_values=1').'">'.$langs->trans("BackToModuleList").'</a>';


print load_fiche_titre($langs->trans($page_name), $linkback, 'object_nsinfo@nsinfo');

// En-tête de configuration
$head = nsinfoAdminPrepareHead();
print dol_get_fiche_head($head, 'settings', $langs->trans($page_name), -1, "object_nsinfo.png@nsinfo");

nsinfoSetup($arrayofparameters);
//nsinfoSetup($arrayofparameters2);
//nsinfoSetup($arrayofparameters3);

print '<center>'.dolGetButtonAction($langs->trans("Update"),'', 'default', $_SERVER["PHP_SELF"] . '?action=rec', '', 1).'</center>';
print '<br><br>';

// Fin de page
print dol_get_fiche_end();

llxFooter();
$db->close();
