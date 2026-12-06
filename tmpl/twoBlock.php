<?php
\defined('_JEXEC') or die;

use Joomla\Module\Builder\Site\Helper\BuilderHelper as H;

H::loadAssets();

$bg     = H::background($params);
$wrap   = trim((string) $params->get('wrap_container', ''));
$bp     = trim((string) $params->get('media_breakpoint', ''));
$width  = trim((string) $params->get('media_width', 'uk-width-auto'));
$left   = str_contains((string) $params->get('media_position', ''), 'first');
$gap    = trim((string) $params->get('two_gap', ''));
$valgn  = trim((string) $params->get('two_valign', 'uk-flex-middle'));
$full   = (bool) $params->get('two_fullimg', 0);
$block  = trim((string) $params->get('block_style', ''));

$secCls     = $full ? ' builder-two-full' . ($bp ? ' builder-bp-' . ltrim($bp, '@') : '') : '';
$gridCls    = trim($full ? $gap : $gap . ' ' . $valgn);
$mediaOuter = trim($width . $bp . ($left ? '' : ' uk-flex-last' . $bp) . ($full ? ' builder-media-full' : ''));
$mediaInner = $full ? '' : trim((string) $params->get('media_style', ''));

$img = H::url($params->get('adv_media'));
$box = (string) $params->get('adv_box', '');
?>
<div id="builder_<?php echo $module->id; ?>"
     class="section builder-bg<?php echo $secCls . $bg['class'] . H::suffix($params); ?>"<?php echo $bg['attr']; ?>
     style="<?php echo $bg['style']; ?>">
    <?php if ($wrap) : ?><div class="<?php echo $wrap; ?>"><?php endif; ?>
    <div class="<?php echo $gridCls; ?>" uk-grid>
        <?php if ($box !== '' || $img) : ?>
        <div class="<?php echo $mediaOuter; ?>">
            <div class="builder-media-in <?php echo $mediaInner; ?>">
                <?php if ($box !== '') : ?>
                    <?php echo $box; ?>
                <?php else : ?>
                    <img src="<?php echo $img; ?>" alt="<?php echo htmlspecialchars((string) $module->title, ENT_COMPAT, 'UTF-8'); ?>" loading="lazy">
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
        <div class="uk-width-expand">
            <div class="builder-text <?php echo $block; ?>">
                <?php echo H::title($module, $params); ?>
                <?php echo $module->content; ?>
            </div>
        </div>
    </div>
    <?php if ($wrap) : ?></div><?php endif; ?>
</div>