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
use Joomla\CMS\Uri\Uri;


$modId 	= 'builder_' 	. $module->id;
$mid 		= "#builder_" . $module->id;

if ($params->get('adv_media')) {
		$medialink =  Uri::root(true) . '/' . HTMLHelper::_('cleanImageURL', $params->get('adv_media'))->url;
		$mediastyle = $mid . ' .media-wrap {background-image: url(' . $medialink . ')}';
    $wa = Factory::getApplication()->getDocument()->getWebAssetManager();
		$wa->addInlineStyle($mediastyle , ['name' => $modId]);    
}

if ($params->get('bg_fixed')) {
	$bg_fixed = $params->get('bg_fixed') ? " fixed" : " none";
}
if ($params->get('backgroundimage')) {
    $url = HTMLHelper::_('cleanImageURL', $params->get('backgroundimage'))->url;
}
if ($params->get('adv_media')) {
    $url_mob = HTMLHelper::_('cleanImageURL', $params->get('adv_media'))->url;
}

if($params->get('bg_type') == 0) {
	$background = $params->get('backgroundcolor') . ";";
	$background_m = $params->get('backgroundcolor') . ";";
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
	$class_kb = '  uk-animation-reverse uk-transform-origin-bottom-right ';
} else {
	$attr_kb = $class_kb = "";
}
if ($fixed) $class_kb .= " bgfix";

// echo $background_m;
$htag = $params->get("header_tag", "h3");
$container = $params->get('wrap_container', 0);
$media_class = $params->get('media_width') . $params->get('media_breakpoint') .$params->get('media_position');
// $content_class = " uk-card uk-card-default uk-card-body uk-card-hover ";
$content_class = $params->get('block_style'); // ? $params->get('block_style') : '';
$content_position =  $params->get('content_position') . " uk-position-large";//" uk-position-center uk-position-large";
$content_width =$params->get('content_width');
$flex_class = " uk-flex uk-flex-right ";
?>
<div id="<?php echo $modId; ?>" class="section full-height <?php echo $class_kb; ?>" <?php echo $attr_kb; ?>>
	
		<div class="<?php echo $content_position; ?>">			
			
				<div class="<?php echo $content_class; ?> <?php echo $content_width; ?>">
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
	<?php echo $mid; ?> .b_title {
		color: var(<?php echo $params->get('choose_colors'); ?>);
	}
</style>	
	
</div>