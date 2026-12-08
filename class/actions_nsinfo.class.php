<?php
/* Copyright (C) 2022-2026 Nicolas SILOBRE <contact@ns-info.fr>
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
 * \file    nsinfo/class/actions_nsinfo.class.php
 * \ingroup nsinfo
 * \brief   Hooks du module NSINFO - Framework
 */

require_once DOL_DOCUMENT_ROOT.'/core/class/commonhookactions.class.php';

/**
 * Classe des hooks du module NSINFO - Framework
 */
class ActionsNsinfo extends CommonHookActions
{
	/**
	 * @var DoliDB Base de données
	 */
	public $db;

	/**
	 * @var string Erreur
	 */
	public $error = '';

	/**
	 * @var string[] Erreurs
	 */
	public $errors = array();

	/**
	 * @var array<string,mixed> Résultats du hook
	 */
	public $results = array();

	/**
	 * @var string Texte affiché par executeHooks() juste après l'appel
	 */
	public $resprints;

	/**
	 * Constructeur
	 *
	 * @param DoliDB $db Base de données
	 */
	public function __construct($db)
	{
		$this->db = $db;
	}

	/**
	 * Page Configuration > Modules (onglet « Modules disponibles ») : accès rapide au framework NSINFO
	 * (logo du framework à droite des filtres de la liste, lien vers ses réglages).
	 *
	 * @param array<string,mixed>	$parameters	Paramètres du hook
	 * @param object				$object		Objet courant
	 * @param string				$action		Action courante
	 * @param HookManager			$hookmanager	Gestionnaire de hooks
	 * @return int								0 = suite du traitement standard
	 */
	public function printFieldPreListTitle($parameters, &$object, &$action, $hookmanager)
	{
		global $langs, $user;

		$contexts = explode(':', isset($parameters['context']) ? $parameters['context'] : '');
		if (!in_array('adminmodules', $contexts) || empty($user->admin)) {
			return 0;
		}

		$langs->load('nsinfo@nsinfo');

		// Logo du framework à droite de la barre de filtres (flottante) : ouvre les réglages de NSINFO - Framework
		$title = $langs->trans('NsinfoSetupPage');
		$out = '<div class="float valignmiddle paddingleft nsinfo-quickaccess">';
		$out .= '<a href="'.dol_buildpath('/nsinfo/admin/setup.php', 1).'" title="'.dol_escape_htmltag($title).'" class="classfortooltip">';
		$out .= '<img src="'.dol_buildpath('/nsinfo/img/object_nsinfo.png', 1).'" alt="'.dol_escape_htmltag($title).'" class="valignmiddle" style="width: 40px; height: auto;">';
		$out .= '</a></div>';

		$this->resprints = $out;
		return 0;
	}
}
