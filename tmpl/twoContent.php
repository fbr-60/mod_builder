<?php
\defined('_JEXEC') or die;

use Joomla\Module\Builder\Site\Helper\BuilderHelper as H;

H::loadAssets();

$bg     = H::background($params);
$wrap   = trim((string) $params->get('wrap_container', 'uk-container'));
$bp     = trim((string) $params->get('media_breakpoint', '')) ?: '@s';
$gap    = trim((string) $params->get('two_gap', ''));
$block  = trim((string) $params->get('block_style', ''));
$img = H::url($params->get('adv_media'));
$sub    = (string) $params->get('adv_box', '');

[$part1, $part2] = H::splitContent((string) $module->content);
?>
<div id="builder_<?php echo $module->id; ?>"
     class="section builder-bg<?php echo $bg['class'] . H::suffix($params); ?>"<?php echo $bg['attr']; ?>
     style="<?php echo $bg['style']; ?>">
    <div class="uk-margin <?php echo $wrap; ?>">
        <?php echo H::title($module, $params); ?>
        <?php if ($sub !== '') : ?><?php echo $sub; ?><?php endif; ?>
        <div class="uk-grid-match <?php echo $gap; ?>" uk-grid>
            <div class="uk-width-1-3<?php echo $bp; ?>"><div class="<?php echo $block; ?>"><?php echo $part1; ?></div></div>
							<div class="uk-width-1-3<?php echo $bp; ?>"><img src="<?php echo $img; ?>" alt="<?php echo htmlspecialchars((string) $module->title, ENT_COMPAT, 'UTF-8'); ?> class="fbr-b" loading="lazy"></div>
						<div class="uk-width-1-3<?php echo $bp; ?>"><div class="<?php echo $block; ?>"><?php echo $part2; ?></div></div>
        </div>
    </div>
</div>