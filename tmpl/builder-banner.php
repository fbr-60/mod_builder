<?php
\defined('_JEXEC') or die;

use Joomla\Module\Builder\Site\Helper\BuilderHelper as H;

H::loadAssets();

$bg        	= H::background($params);
$container 	= trim((string) $params->get('wrap_container', 'uk-container'));
$width 			= trim((string) $params->get('content_width', 'uk-width-auto'));
$content   	= trim((string) $params->get('content_position', '') . ' ' . $params->get('overlay', ''));
?>
<div id="builder_<?php echo $module->id; ?>"
     class="section banner uk-width-1-1 builder-bg<?php echo $bg['class'] . H::suffix($params); ?>"<?php echo $bg['attr']; ?>
     style="<?php echo $bg['style']; ?>">
    <div class="intro <?php echo $container; ?>">
        <div class="builder-content uk-padding <?php echo $content; ?>">
					<div class="<?php echo $width; ?>">
            <?php echo H::title($module, $params); ?>
            <?php echo $module->content; ?>
					</div>
        </div>
    </div>
</div>