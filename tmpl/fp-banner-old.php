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
$arr = [
	".uk-position-top-right", 
	".uk-position-top-center", 
	".uk-position-center"
];
if ($params->get('backgroundimage')) {
    $url = HTMLHelper::_('cleanImageURL', $params->get('backgroundimage'))->url; 
		//echo $url; 
}
	$mid = "#builder_" . $modId; ?>

<style>
	<?php echo $mid; ?> {
		background-image: url(/<?php echo $url; ?>);
		background-repeat: no-repeat;
		bacgkround-size: cover;
	}
	.uk-position-cover {
		margin-top: 80px;
		display: flex;
		flex-direction: column;
		align-items: center;
		justify-content: center;
	}
</style>
<?php

//$rotate_class_media = 'uk-toggle="cls: uk-position-top-left uk-position-center; mode: media; media: @l"';


$breakp = $params->get("media_breakpoint");
$i = 0;
$advimg = '';
$mob_img = HTMLHelper::_('cleanImageURL', $params->get('adv_media'))->url;
?>	
	<div id="<?php echo "builder_" . $modId; ?>" class="section banner uk-width-1-1 <?php echo $suffix; ?>">
		<div class="intro uk-width-1-1<?php echo $modContainer; ?>">
			<?php if($mob_img) : ?>
			<div><img class="uk-hidden<?php echo $breakp; ?>" src="<?php echo $mob_img; ?>" alt="bg img"></div>
			<?php endif; ?>
			<div class="right_p33">
				<div class="uk-position-cover uk-overlay uk-overlay-primary  uk-padding">

					<div class="uk-h1 uk-text-center"><?php echo $module->title; ?></div>
					<?php echo $module->content; ?>
				</div>
			</div>
		</div>
	</div>	



    


