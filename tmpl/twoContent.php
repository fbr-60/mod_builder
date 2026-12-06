<?php
\defined('_JEXEC') or die;

use Joomla\Module\Builder\Site\Helper\BuilderHelper as H;

H::loadAssets();

$bg     = H::background($params);
$wrap   = trim((string) $params->get('wrap_container', 'uk-container'));
$bp     = trim((string) $params->get('media_breakpoint', '')) ?: '@s';
$gap    = trim((string) $params->get('two_gap', ''));
$block  = trim((string) $params->get('block_style', ''));
$sub    = (string) $params->get('adv_box', '');

[$part1, $part2] = H::splitContent((string) $module->content);
?>
<div id="builder_<?php echo $module->id; ?>"
     class="section builder-bg<?php echo $bg['class'] . H::suffix($params); ?>"<?php echo $bg['attr']; ?>
     style="<?php echo $bg['style']; ?>">
    <div class="<?php echo $wrap; ?>">
        <?php echo H::title($module, $params); ?>
        <?php if ($sub !== '') : ?><h3 class="uk-h2 uk-text-large"><?php echo $sub; ?></h3><?php endif; ?>
        <div class="uk-grid-match <?php echo $gap; ?>" uk-grid>
            <div class="uk-width-1-2<?php echo $bp; ?>"><div class="<?php echo $block; ?>"><?php echo $part1; ?></div></div>
            <div class="uk-width-1-2<?php echo $bp; ?>"><div class="<?php echo $block; ?>"><?php echo $part2; ?></div></div>
        </div>
    </div>
</div>