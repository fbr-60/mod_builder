<?php

defined('_JEXEC') or die;

use Joomla\Module\Builder\Site\Helper\BuilderHelper as H;

H::loadAssets();

$bg       = H::background($params);
$position = trim((string) $params->get('content_position', ''));
$block    = trim((string) $params->get('block_style', '') . ' ' . $params->get('content_width', ''));
?>
<div id="builder_<?php echo $module->id; ?>"
     class="section full-height builder-bg<?php echo $bg['class'] . H::suffix($params); ?>"<?php echo $bg['attr']; ?>
     style="<?php echo $bg['style']; ?>">
    <div class="<?php echo $position; ?>">
        <div class="<?php echo $block; ?>">
            <?php echo H::title($module, $params); ?>
            <?php echo $module->content; ?>
        </div>
    </div>
</div>