<?php
namespace Joomla\Module\Builder\Site\Helper;

\defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Uri\Uri;
use Joomla\Registry\Registry;

abstract class BuilderHelper
{
    private const TAGS = ['h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div', 'span', 'strong'];

    public static function loadAssets(): void
		{
				Factory::getApplication()->getDocument()->getWebAssetManager()
						->registerAndUseStyle('mod_builder', 'mod_builder/builder.css', ['version' => 'auto']);
		}

    /** Путь из media-поля -> безопасный URL (учитывает подпапку сайта) */
    public static function url(?string $value): string
    {
        if (!$value) {
            return '';
        }

        $clean = HTMLHelper::_('cleanImageURL', $value)->url;

        if (!preg_match('#^(https?:)?//#', $clean)) {
            $clean = Uri::root(true) . '/' . ltrim($clean, '/');
        }

        return str_replace([' ', "'", '"', '(', ')'], ['%20', '%27', '%22', '%28', '%29'], $clean);
    }

    /** Фон, анимация, цвет заголовка -> class / attr / style для корневого div */
    public static function background(Registry $params): array
    {
        $vars  = [];
        $class = '';
        $attr  = '';
        $type  = (int) $params->get('bg_type', 2);

        if ($type === 0 || $type === 1) {
            $color = (string) $params->get('backgroundcolor', '');
            if (preg_match('/^#[0-9a-f]{3,8}$/i', $color)) {
                $vars['--b-color'] = $color;
            }
        }

        if ($type === 1) {
            $desk = self::url($params->get('backgroundimage'));
            $mob  = self::url($params->get('adv_media')) ?: $desk;
            $desk = $desk ?: $mob;

            if ($mob) {
                $vars['--b-bg-m'] = 'url(' . $mob . ')';
            }
            if ($desk) {
                $vars['--b-desk'] = 'url(' . $desk . ')';
            }
        }

        $title = (string) $params->get('choose_colors', '');
        if (str_starts_with($title, '--')) {
            $vars['--b-title'] = 'var(' . preg_replace('/[^a-z0-9_-]/i', '', $title) . ')';
        } elseif (preg_match('/^#[0-9a-f]{3,8}$/i', $title)) {
            $vars['--b-title'] = $title;
        }

        if ($params->get('bg_animate')) {
            $class .= ' uk-animation-reverse uk-transform-origin-bottom-right';
            $attr  .= ' uk-scrollspy="cls: uk-animation-kenburns; repeat: true"';
        }

        if ($params->get('bg_fixed')) {
            $class .= ' bgfix';
        }

        $style = '';
        foreach ($vars as $k => $v) {
            $style .= $k . ':' . $v . ';';
        }

        return [
            'class' => $class,
            'attr'  => $attr,
            'style' => htmlspecialchars($style, ENT_COMPAT | ENT_HTML5, 'UTF-8'),
        ];
    }

    /** Заголовок: учитывает «Показать заголовок» модуля */
    public static function title(object $module, Registry $params, string $class = 'uk-h2 uk-text-center b_title'): string
    {
        if (empty($module->showtitle) || trim((string) $module->title) === '') {
            return '';
        }
				
				if ($params->get('header_class', '')) {
					$class = (string) $params->get('header_class', '');
				}
        $tag = (string) $params->get('header_tag', '');
        $tag = in_array($tag, self::TAGS, true) ? $tag : 'h3';

        return '<' . $tag . ' class="' . $class . '">'
            . htmlspecialchars($module->title, ENT_COMPAT, 'UTF-8')
            . '</' . $tag . '>';
    }

    /** Общие классы: суффикс модуля */
    public static function suffix(Registry $params): string
    {
        $sfx = trim((string) $params->get('moduleclass_sfx', ''));

        return $sfx !== '' ? ' ' . htmlspecialchars($sfx, ENT_COMPAT, 'UTF-8') : '';
    }
		
		public static function splitContent(string $html, string $marker = '{x2t}'): array
	{
    $pos = strpos($html, $marker);

    if ($pos === false) {
        return [$html, ''];
    }

    $a = substr($html, 0, $pos);
    $b = substr($html, $pos + \strlen($marker));

    $void  = ['br', 'hr', 'img', 'input', 'meta', 'link', 'source', 'wbr'];
    $stack = [];

    preg_match_all('#<(/?)([a-z][a-z0-9]*)\b[^>]*?(/?)>#i', $a, $m, PREG_SET_ORDER);

    foreach ($m as $t) {
        $name = strtolower($t[2]);

        if ($t[3] === '/' || \in_array($name, $void, true)) {
            continue;
        }

        if ($t[1] === '/') {
            for ($i = \count($stack) - 1; $i >= 0; $i--) {
                if ($stack[$i][0] === $name) {
                    array_splice($stack, $i);
                    break;
                }
            }
        } else {
            $stack[] = [$name, $t[0]];
        }
    }

    foreach (array_reverse($stack) as $s) {
        $a .= '</' . $s[0] . '>';
    }

    foreach ($stack as $s) {
        $b = $s[1] . $b;
    }
    // порядок открывающих: внешний первым
    $open = implode('', array_column($stack, 1));
    $b    = $open . substr($b, \strlen($open));

    $empty = '#<(p|div|span|h[1-6])[^>]*>(\s|&nbsp;|<br\s*/?>)*</\1>#i';

    return [trim(preg_replace($empty, '', $a)), trim(preg_replace($empty, '', $b))];
	}	
}