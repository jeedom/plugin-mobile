<?php
/* This file is part of Jeedom.
 *
 * Jeedom is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * Jeedom is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with Jeedom. If not, see <http://www.gnu.org/licenses/>.
 */
require_once dirname(__FILE__) . '/../../../core/php/core.inc.php';
include_file('core', 'authentification', 'php');
if (!isConnect()) {
	include_file('desktop', '404', 'php');
	die();
}
?>

<form class="form-horizontal">
	<fieldset>
		<legend>
			<i class="fas fa-mobile-alt"></i> {{Notifications de l'app}}
		</legend>
		<div class="form-group">
			<label class="col-sm-3 control-label">{{Réponse Ask sensible à la case : }}</label>
			<div class="col-sm-1">
				<input type="checkbox" class="configKey orm-control" data-l1key="askCasse" />
			</div>
		</div>
		<div class="form-group">
			<label class="col-sm-3 control-label">{{Ne pas signaler dans le centre des messages les notifications non délivrées}}
				<sup><i class="fas fa-question-circle tooltips" title="{{Lorsque le service de notification est désactivé dans les paramètres du téléphone (mode veille, économie d'énergie...), l'échec est seulement écrit dans le log du plugin}}"></i></sup>
			</label>
			<div class="col-sm-1">
				<input type="checkbox" class="configKey" data-l1key="hideNotifsBGDisabled" />
			</div>
		</div>
		</div>
	</fieldset>
</form>