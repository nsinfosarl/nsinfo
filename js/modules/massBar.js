/* Copyright (C) 2026 Nicolas SILOBRE <contact@ns-info.fr>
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
 * \file    js/modules/massBar.js
 * \ingroup nsinfo
 * \brief   Barre des actions de masse (nsinfoMassBar() de lib/nsinfo.lib.php) : flottante en bas de l'écran dès qu'une
 *          case .checkforselect du formulaire est cochée. La case .nsinfo-massall coche les lignes de son tableau (ou de son bloc
 *          .nsinfo-masszone, pour une liste sans tableau).
 */

if (!window.nsinfo) {
	window.nsinfo = {};
}

if (!window.nsinfo.massBar) {
	window.nsinfo.massBar = {};

	/**
	 * Barre flottante centrée sur la liste (et non sur le menu de gauche) ; place libre en bas de page pour ne rien cacher
	 *
	 * @param {jQuery} form Formulaire de la liste
	 * @param {jQuery} bar  Barre
	 * @return {void}
	 */
	window.nsinfo.massBar.place = function(form, bar) {
		if (!bar.length || bar.css('position') !== 'fixed') {
			return;
		}
		var r = form[0].getBoundingClientRect();
		var half = bar.outerWidth() / 2 + 12;
		var x = Math.min(r.right, window.innerWidth) / 2 + Math.max(r.left, 0) / 2;
		bar.css('left', Math.max(half, Math.min(window.innerWidth - half, x)) + 'px');
		$('#id-right, #id-container').first().toggleClass('nsinfo-massspace', bar.is(':visible'));
	};

	/**
	 * Barre et cases « tout cocher » mises à jour selon les lignes cochées
	 *
	 * @param {jQuery} form Formulaire de la liste
	 * @return {void}
	 */
	window.nsinfo.massBar.refresh = function(form) {
		var bar = form.find('.nsinfo-massbar');
		// Un même élément peut figurer dans deux tableaux : compté une fois
		var ids = {};
		form.find('.checkforselect:checked').each(function() {
			ids[this.value] = 1;
		});
		var nb = Object.keys(ids).length;
		bar.find('.nsinfo-massnb').each(function() {
			$(this).text(String($(this).attr('data-text')).replace('__NB__', nb));
		});
		// Le choix en cours reste affiché, mais ne se valide pas sans sélection
		if (bar.hasClass('nsinfo-massbar-step')) {
			bar.find('.nsinfo-massok').prop('disabled', !nb);
		} else {
			bar.toggleClass('nsinfo-massbar-on', nb > 0);
			// Menu du cœur (selectMassAction) : affiché même si les lignes ont été ajoutées après le chargement
			if (typeof window.initCheckForSelect === 'function') {
				bar.find('.nsinfo-massmenu select[name]').each(function() {
					window.initCheckForSelect(0, this.name, 'checkforselect');
				});
			}
		}
		window.nsinfo.massBar.place(form, bar);
		form.find('.nsinfo-massall').each(function() {
			var boxes = $(this).closest('table, .nsinfo-masszone').find('.checkforselect');
			var on = boxes.filter(':checked').length;
			this.checked = on > 0 && on === boxes.length;
			this.indeterminate = on > 0 && on < boxes.length;
		});
	};

	$(document).on('change', '.nsinfo-massall', function() {
		$(this).closest('table, .nsinfo-masszone').find('.checkforselect').prop('checked', this.checked).trigger('change');
	});

	$(document).on('change', '.checkforselect', function() {
		var form = $(this).closest('form');
		if (!form.find('.nsinfo-massbar').length) {
			return;
		}
		form.find('.checkforselect[value="' + this.value + '"]').not(this).prop('checked', this.checked);
		window.nsinfo.massBar.refresh(form);
	});

	// Cases changées par le script de Dolibarr sans évènement (clic sur la ligne, « tout cocher » du cœur)
	$(document).on('click', 'tr.row-with-select, .checkallactions', function() {
		var form = $(this).closest('form');
		setTimeout(function() {
			window.nsinfo.massBar.refresh(form);
		}, 0);
	});

	$(document).on('click', '.nsinfo-massnone', function() {
		var form = $(this).closest('form');
		form.find('.checkallactions').prop('checked', false);
		form.find('.checkforselect:checked').prop('checked', false).trigger('change');
		window.nsinfo.massBar.refresh(form);
	});

	$(window).on('resize', function() {
		$('.nsinfo-massbar').each(function() {
			window.nsinfo.massBar.place($(this).closest('form'), $(this));
		});
	});

	$(function() {
		$('.nsinfo-massbar').each(function() {
			window.nsinfo.massBar.refresh($(this).closest('form'));
		});
	});
}
