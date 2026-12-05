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


if ($params->get('backgroundimage')) {
    $url = HTMLHelper::_('cleanImageURL', $params->get('backgroundimage'))->url;
}
if ($params->get('adv_media')) {
    $url_mob = HTMLHelper::_('cleanImageURL', $params->get('adv_media'))->url;
}
	$mid = "#builder_" . $modId;
	if($params->get('bg_type') == 0) {
		$background = "background:  " . $params->get('backgroundcolor') . ";";
	} elseif($params->get('bg_type') == 1) {
		$background = $params->get('backgroundcolor', '') . " url(/" . $url . ");";//img
		$background_m = $params->get('backgroundcolor', '') . " url(/" . $url_mob . ");";//img
	} else {
		$background = "none;";// none
		$background_m = "none;";// none
	}
	

$animate = $params->get("bg_animate");
$fixed = $params->get("bg_fixed");
if ($animate == 1) {
	$attr_kb = 'uk-scrollspy="cls: uk-animation-kenburns; repeat: true"';
	$class_kb = '  uk-animation-reverse uk-transform-origin-top-right ';
} else {
	$attr_kb = $class_kb = "";
}
if ($fixed) $class_kb .= " bgfix";

$adv_class = "uk-position-bottom-right uk-position-medium uk-overlay uk-overlay-primary";
$rotate_class_media = 'uk-toggle="cls: uk-position-left uk-position-cover; mode: media; media: @m"';
$adv_pos = $params->get('adv_box') ?  $adv_class : "uk-hidden";

$contentClass = $params->get("content_position") . $params->get("overlay");
$breakp = $params->get("media_breakpoint");
$i = 0;
$advimg = '';
$mob_img = HTMLHelper::_('cleanImageURL', $params->get('adv_media'))->url;
$htag = $params->get("header_tag", "h3");
?>	
		
<div id="<?php echo "builder_" . $modId; ?>" 
			class="section banner uk-width-1-1 <?php echo $suffix; ?><?php echo $class_kb; ?>"<?php echo $attr_kb; ?>>
		
		<div class="intro uk-width-1-1<?php echo $modContainer; ?>">
			<?php if($mob_img) : ?>
			<!--div><img class="uk-hidden<?php echo $breakp; ?>" src="<?php echo $mob_img; ?>" alt="bg img"></div-->
			<?php endif; ?>
			
				<div class="builder-conten uk-padding<?php echo $contentClass; ?>" <?php // echo $rotate_class_media; ?> >
					<<?php echo $htag; ?> class="uk-h1 uk-text-center b_title"><?php echo $module->title; ?></<?php echo $htag; ?>>
					<?php echo $module->content; ?>
				</div>
		</div>


<style>
	<?php echo $mid; ?> {
		background: <?php  echo $background_m; ?>
		background-repeat: no-repeat;
		background-size: cover;	
		@media(min-width: 640px) {
			background: <?php  echo $background; ?>
			background-repeat: no-repeat;
			background-size: cover;
		}		
	}
	<?php echo $mid; ?> .builder-conten {
		display: flex;
		flex-direction: column;
		align-items: center;
		justify-content: center;
	}
	<?php echo $mid; ?> .b_title {
		color: var(<?php echo $params->get('chose_colors'); ?>);
	}
	
</style>


</div>	
    


