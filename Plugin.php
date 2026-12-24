<?php

namespace TypechoPlugin\CuteSun;

use Typecho\Plugin\PluginInterface;
use Typecho\Widget\Helper\Form;
use Typecho\Widget\Helper\Form\Element\Radio;
use Widget\Options;

if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}

/**
 * A cute interactive widget plugin with multiple styles (Sun, Pixel Cat, Pixel Coffee, Kanji Badge).
 *
 * @package CuteSun
 * @author Sluke
 * @version 1.1.0
 * @link http://typecho.org
 */
class Plugin implements PluginInterface
{
    private const INITIAL_CLASSES = [
        'sun' => 'active',
        'cat' => 'cat-orange',
        'coffee' => 'active',
        'badge' => 'badge-kame',
    ];

    private const BASE_CSS =
        '#cute-widget-container{position:fixed;right:30px;bottom:30px;width:60px;height:60px;display:flex;align-items:center;justify-content:center;cursor:pointer;z-index:9999;user-select:none;-webkit-user-select:none;-webkit-tap-highlight-color:transparent;touch-action:manipulation;contain:layout style;transition:transform .2s}'
        . '#cute-widget-container:active{transform:scale(.9)}'
        . '@media(prefers-reduced-motion:reduce){#cute-widget-container,#cute-widget-container *{animation:none!important;transition:none!important}}'
        . '@media print{#cute-widget-container{display:none}}';

    private const STYLE_CSS = [
        'sun' =>
            '#cute-widget-container .cs-svg{display:block;overflow:visible}'
            . '#cute-widget-container .cs-face{transition:fill .3s}'
            . '#cute-widget-container .cs-on{opacity:0;transition:opacity .25s}'
            . '#cute-widget-container .cs-off{opacity:1;transition:opacity .2s}'
            . '#cute-widget-container.active .cs-face{fill:#ffeb3b}'
            . '#cute-widget-container.active .cs-on{opacity:1}'
            . '#cute-widget-container.active .cs-off{opacity:0}',

        'cat' =>
            '#cute-widget-container .cs-cat{display:block;color:var(--cat-color);transition:color .3s}'
            . '#cute-widget-container.cat-orange{--cat-color:#ff9800}'
            . '#cute-widget-container.cat-yellow{--cat-color:#ffeb3b}'
            . '#cute-widget-container.cat-white{--cat-color:#e0e0e0}'
            . '#cute-widget-container.cat-black{--cat-color:#212121}'
            . '#cute-widget-container.cat-brown{--cat-color:#795548}',

        'coffee' =>
            '#cute-widget-container .cs-cup{display:block;transform:translateY(2px)}'
            . '#cute-widget-container .cs-fill{opacity:0;transition:opacity .2s}'
            . '#cute-widget-container.active .cs-fill{opacity:1}'
            . '#cute-widget-container .cs-s{position:absolute;width:4px;height:4px;background:#ccc;opacity:0;pointer-events:none}'
            . '#cute-widget-container.active .cs-s{will-change:transform,opacity;animation:cs-rise 1.5s infinite linear}'
            . '#cute-widget-container .s1{left:18px;top:15px}'
            . '#cute-widget-container .s2{left:28px;top:18px}'
            . '#cute-widget-container .s3{left:38px;top:14px}'
            . '#cute-widget-container.active .s2{animation-delay:.5s}'
            . '#cute-widget-container.active .s3{animation-delay:1s}'
            . '@keyframes cs-rise{0%{transform:translate3d(0,0,0);opacity:0}20%{opacity:.8}80%{opacity:.4}100%{transform:translate3d(0,-16px,0);opacity:0}}',

        'badge' =>
            '#cute-widget-container .badge-inner{width:50px;height:50px;background:#fff;border:4px solid var(--badge-color,#333);border-radius:50%;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 10px rgba(0,0,0,.1);box-sizing:border-box;transition:border-color .3s}'
            . '#cute-widget-container .badge-text{font:900 28px/1 "Kaiti","STKaiti","PingFang SC","Microsoft YaHei",serif;color:var(--badge-color,#333);transition:color .3s}'
            . '#cute-widget-container.badge-kame{--badge-color:#333}'
            . '#cute-widget-container.badge-kai{--badge-color:#e53935}'
            . '#cute-widget-container.badge-go{--badge-color:#8e24aa}'
            . '#cute-widget-container.badge-super{--badge-color:#ffb300}',
    ];

    private const STYLE_HTML = [
        'sun' =>
            '<svg class="cs-svg" viewBox="0 0 60 60" width="60" height="60" aria-hidden="true">'
            . '<defs><radialGradient id="cs-g"><stop offset="55%" stop-color="#ffeb3b" stop-opacity=".8"/><stop offset="100%" stop-color="#ffeb3b" stop-opacity="0"/></radialGradient></defs>'
            . '<circle class="cs-on" cx="30" cy="30" r="35" fill="url(#cs-g)"/>'
            . '<path class="cs-on" d="M30-6v10M30 56v10M-6 30h10M56 30h10M48.4 11.6l7.1-7.1M48.4 48.4l7.1 7.1M11.6 48.4l-7.1 7.1M11.6 11.6l-7.1-7.1" stroke="#000" stroke-width="2"/>'
            . '<circle class="cs-face" cx="30" cy="30" r="19" fill="#ffd700" stroke="#000" stroke-width="2"/>'
            . '<g class="cs-off"><circle cx="24" cy="26" r="2"/><circle cx="36" cy="26" r="2"/><path d="M27 37h6" stroke="#000" stroke-width="2" stroke-linecap="round"/></g>'
            . '<g class="cs-on"><path d="M22 27.5a3 2.5 0 0 1 6 0M32 27.5a3 2.5 0 0 1 6 0M23.5 36.5a6.5 4.5 0 0 0 13 0" fill="none" stroke="#000" stroke-width="2" stroke-linecap="round"/><ellipse cx="21" cy="33.5" rx="3" ry="1.5" fill="#ffab91"/><ellipse cx="39" cy="33.5" rx="3" ry="1.5" fill="#ffab91"/></g>'
            . '</svg>',

        'cat' =>
            '<svg class="cs-cat" viewBox="0 0 15 15" width="60" height="60" shape-rendering="crispEdges" aria-hidden="true">'
            . '<path fill="currentColor" fill-rule="evenodd" d="M4 2h2v1h1v1h1V3h1V2h2v1h1v1h1v2h1v4h-1v1h-1v1h-1v1H4v-1H3v-1H2v-1H1V6h1V4h1V3h1zM2 7h3v2H2zM10 7h3v2h-3z"/>'
            . '</svg>',

        'coffee' =>
            '<svg class="cs-cup" viewBox="0 0 15 15" width="60" height="60" shape-rendering="crispEdges" aria-hidden="true">'
            . '<rect class="cs-fill" x="4" y="6" width="6" height="4" fill="#6d4c41"/>'
            . '<path fill="#333" fill-rule="evenodd" d="M3 5h8v1h2v3h-2v1h-1v1H4v-1H3zM4 6h6v4H4zM11 7h1v1h-1z"/>'
            . '</svg>'
            . '<span class="cs-s s1"></span><span class="cs-s s2"></span><span class="cs-s s3"></span>',

        'badge' =>
            '<div class="badge-inner"><span class="badge-text">龟</span></div>',
    ];

    private const TOGGLE_JS =
        '(function(){var w=document.getElementById("cute-widget-container");w&&w.addEventListener("click",function(){w.classList.toggle("active")})})();';

    private const STYLE_JS = [
        'sun' => self::TOGGLE_JS,
        'coffee' => self::TOGGLE_JS,
        'cat' =>
            '(function(){var w=document.getElementById("cute-widget-container");if(!w)return;var s=["cat-orange","cat-yellow","cat-white","cat-black","cat-brown"],i=0;w.addEventListener("click",function(){var n=(i+1)%5;w.classList.replace(s[i],s[n]);i=n})})();',
        'badge' =>
            '(function(){var w=document.getElementById("cute-widget-container");if(!w)return;var s=["badge-kame","badge-kai","badge-go","badge-super"],t=["龟","界","悟","超"],e=w.firstElementChild&&w.firstElementChild.firstElementChild,i=0;w.addEventListener("click",function(){var n=(i+1)%4;w.classList.replace(s[i],s[n]);if(e)e.textContent=t[n];i=n})})();',
    ];

    /** @var string|null Request-level cached style option */
    private static ?string $resolvedStyle = null;

    /** @var bool Whether styles were already emitted in <head> */
    private static bool $styleRendered = false;

    /**
     * Activate plugin
     */
    public static function activate()
    {
        \Typecho\Plugin::factory('Widget_Archive')->header = [__CLASS__, 'renderHeader'];
        \Typecho\Plugin::factory('Widget_Archive')->footer = [__CLASS__, 'render'];
    }

    /**
     * Deactivate plugin
     */
    public static function deactivate()
    {
    }

    /**
     * Config panel
     *
     * @param Form $form
     */
    public static function config(Form $form)
    {
        $style = new Radio('style', [
            'sun' => _t('Cute Sun'),
            'cat' => _t('Pixel Cat (Color Cycling)'),
            'coffee' => _t('Pixel Coffee (Steaming/Empty)'),
            'badge' => _t('Kanji Badge (Character Cycling)')
        ], 'sun', _t('Widget Style'), _t('Choose the appearance of the widget.'));
        $form->addInput($style);
    }

    /**
     * Personal config panel
     *
     * @param Form $form
     */
    public static function personalConfig(Form $form)
    {
    }

    /**
     * Emit widget styles in <head> to avoid FOUC and late-body style recalculation.
     *
     * @param mixed $header
     * @param mixed $archive
     * @return void
     */
    public static function renderHeader($header = null, $archive = null): void
    {
        if (self::$styleRendered) {
            return;
        }

        self::$styleRendered = true;
        $style = self::getStyle();

        echo '<style id="cute-widget-style">', self::BASE_CSS, self::STYLE_CSS[$style], '</style>', "\n";
    }

    /**
     * Render the plugin widget in <footer>.
     *
     * @param mixed $archive
     * @return void
     */
    public static function render($archive = null): void
    {
        $style = self::getStyle();

        // Fallback if plugin was upgraded without re-activating to register the header hook
        if (!self::$styleRendered) {
            self::renderHeader();
        }

        echo '<div id="cute-widget-container" class="style-', $style, ' ', self::INITIAL_CLASSES[$style], '" data-style="', $style, '">',
            self::STYLE_HTML[$style],
            '</div>',
            '<script>', self::STYLE_JS[$style], '</script>', "\n";
    }

    /**
     * Resolve and cache the active widget style for this request.
     */
    private static function getStyle(): string
    {
        if (self::$resolvedStyle !== null) {
            return self::$resolvedStyle;
        }

        $style = 'sun';
        try {
            $pluginOptions = Options::alloc()->plugin('CuteSun');
            if (isset($pluginOptions->style) && is_string($pluginOptions->style)) {
                $style = $pluginOptions->style;
            }
        } catch (\Throwable $e) {
            // Fallback to default style
        }

        if (!isset(self::INITIAL_CLASSES[$style])) {
            $style = 'sun';
        }

        self::$resolvedStyle = $style;
        return $style;
    }
}
