<?php
\defined('_JEXEC') or die;

use Joomla\Module\Builder\Site\Helper\BuilderHelper as H;

H::loadAssets();

$bg        = H::background($params);
$container = trim((string) $params->get('wrap_container', 'uk-container'));
$content   = trim((string) $params->get('content_position', '') . ' ' . $params->get('overlay', ''));
?>
<div id="builder_<?php echo $module->id; ?>"
     class="section banner uk-width-1-1 builder-bg<?php echo $bg['class'] . H::suffix($params); ?>"<?php echo $bg['attr']; ?>
     style="<?php echo $bg['style']; ?>">
    <div class="intro <?php echo $container; ?>">
		<div class="uk-width-large">
        <div class="builder-content uk-padding <?php echo $content; ?>">
            <?php echo H::title($module, $params); ?>
            <?php echo $module->content; ?>
        </div>
    </div>
		</div>
</div>