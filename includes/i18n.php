<?php
declare(strict_types=1);

const SUPPORTED_LANGS = ['zh', 'en'];

/** @var array<string, string> */
$GLOBALS['_i18n'] = [];
$GLOBALS['_lang'] = DEFAULT_LANG;

function initI18n(): void
{
    $lang = DEFAULT_LANG;

    if (!empty($_GET['lang']) && in_array($_GET['lang'], SUPPORTED_LANGS, true)) {
        $lang = $_GET['lang'];
        $_SESSION['lang'] = $lang;
        setcookie('lang', $lang, [
            'expires' => time() + 60 * 60 * 24 * 365,
            'path' => '/',
            'httponly' => false,
            'samesite' => 'Lax',
        ]);
    } elseif (!empty($_SESSION['lang']) && in_array($_SESSION['lang'], SUPPORTED_LANGS, true)) {
        $lang = $_SESSION['lang'];
    } elseif (!empty($_COOKIE['lang']) && in_array($_COOKIE['lang'], SUPPORTED_LANGS, true)) {
        $lang = $_COOKIE['lang'];
        $_SESSION['lang'] = $lang;
    }

    $GLOBALS['_lang'] = $lang;
    $file = __DIR__ . '/../lang/' . $lang . '.php';
    $fallback = __DIR__ . '/../lang/en.php';

    $messages = is_file($file) ? require $file : [];
    $en = is_file($fallback) ? require $fallback : [];
    $GLOBALS['_i18n'] = array_merge($en, is_array($messages) ? $messages : []);
}

function currentLang(): string
{
    return (string) $GLOBALS['_lang'];
}

function t(string $key, array $replace = []): string
{
    $text = $GLOBALS['_i18n'][$key] ?? $key;
    foreach ($replace as $k => $v) {
        $text = str_replace('{' . $k . '}', (string) $v, $text);
    }
    return $text;
}

function langUrl(string $lang): string
{
    $path = strtok($_SERVER['REQUEST_URI'] ?? '/', '?') ?: '/';
    $query = $_GET;
    $query['lang'] = $lang;
    return $path . '?' . http_build_query($query);
}

function langSwitcherHtml(): string
{
    $current = currentLang();
    $html = '<div class="lang-switch" role="group" aria-label="' . e(t('lang_label')) . '">';
    foreach (SUPPORTED_LANGS as $code) {
        $label = $code === 'zh' ? t('lang_zh') : t('lang_en');
        $active = $code === $current ? ' is-active' : '';
        $html .= '<a class="lang-btn' . $active . '" href="' . e(langUrl($code)) . '">' . e($label) . '</a>';
    }
    $html .= '</div>';
    return $html;
}

/**
 * Expose selected translation keys to JavaScript.
 *
 * @param list<string> $keys
 */
function i18nScript(array $keys = []): string
{
    $bag = [
        'lang' => currentLang(),
        't' => [],
    ];

    if ($keys === []) {
        $bag['t'] = $GLOBALS['_i18n'];
    } else {
        foreach ($keys as $key) {
            $bag['t'][$key] = t($key);
        }
    }

    return '<script>window.I18N = ' . json_encode($bag, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) . ';</script>';
}
