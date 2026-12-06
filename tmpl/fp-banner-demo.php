<?php

/**
 * @package     Joomla.Site
 * @subpackage  mod_custom
 *
 * @copyright   (C) 2009 Open Source Matters, Inc. <https://www.joomla.org>
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Helper\ModuleHelper;
use Joomla\CMS\Uri\Uri;

$modContainer  = " uk-container"; // настройка
$modId =  $module->id;
$suffix = $params->get('moduleclass_sfx', '');
$base_pos  =  ' uk-position-large fbr uk-position-center-right';
$media_pos =  ' uk-toggle="cls: uk-position-center-right uk-position-center; mode: media; media: @m"';

if ($params->get('backgroundimage')) {
    $url = HTMLHelper::_('cleanImageURL', $params->get('backgroundimage'))->url; 
}
if ($params->get('adv_media')) {
    $url_mob = HTMLHelper::_('cleanImageURL', $params->get('adv_media'))->url;
}
	if($params->get('bg_type') == 0) {
		$background = "background:  " . $params->get('backgroundcolor') . ";";
	} elseif($params->get('bg_type') == 1) {
		$background = "background: " . $params->get('backgroundcolor', '') . " url(/" . $url . ");";//img
		$background_m = "background: " . $params->get('backgroundcolor', '') . " url(/" . $url_mob . ");";//img
	} else {
		$background = "background: none;";// none
	}
 ?>


<?php
$breakp = $params->get("media_breakpoint");
$i = 0;
$advimg = '';
$mob_img = HTMLHelper::_('cleanImageURL', $params->get('adv_media'))->url;
?>	
<div id="builder_173" class="section banner demo_173 uk-width-1-1 ">
	<div class="intro  uk-container">
		
		<div class="small_content">
			<img class="intro_fw uk-po" src="/images/sh_1m.webp" alt="bg img">
			<div class="content-builder">
					<h1 class="uk-h1 uk-text-center">Вариант баннера. Тема Nostalgia</h1>
					<p>Основная задача. Дать возможность пользователю создавать баннеры самостоятельно с минимальными усилиями.</p>
					<p>Модуль разрабатывался долго и тестировался на различных устройствах и в разных режимах.</p>											
				</div>
		</div>
		
			<div class="large_content">				
				<div class="content-builder <?php echo $base_pos ?>" <?php echo $media_pos; ?>>
					<h1 class="uk-h1 uk-text-center">Вариант баннера. Тема Nostalgia</h1>
					<p>Основная задача. Дать возможность пользователю создавать баннеры самостоятельно с минимальными усилиями.</p>
					<p>Модуль разрабатывался долго и тестировался на различных устройствах и в разных режимах.</p>											
				</div>
			</div>
			
	</div>
</div>	



    


