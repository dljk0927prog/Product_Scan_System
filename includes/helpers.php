<?php
declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function jsonResponse(array $payload, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

function basePath(): string
{
    static $base = null;
    if ($base !== null) {
        return $base;
    }

    // App root = directory that contains this includes/ folder
    $appRootFs = realpath(__DIR__ . '/..');
    $docRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');

    if ($appRootFs && $docRoot && str_starts_with($appRootFs, $docRoot)) {
        $relative = str_replace('\\', '/', substr($appRootFs, strlen($docRoot)));
        $base = rtrim($relative, '/');
        return $base;
    }

    // Fallback for atypical setups
    $script = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    while ($script !== '' && $script !== '/' && !is_file($_SERVER['DOCUMENT_ROOT'] . $script . '/includes/bootstrap.php')) {
        $script = dirname($script);
        if ($script === '\\' || $script === '.') {
            $script = '';
            break;
        }
    }
    $base = rtrim($script, '/');
    return $base;
}

function url(string $path = ''): string
{
    $path = ltrim($path, '/');
    $base = basePath();
    if ($path === '') {
        return $base === '' ? '/' : $base . '/';
    }
    return ($base === '' ? '' : $base) . '/' . $path;
}

function normalizeBarcode(string $barcode): string
{
    return preg_replace('/\s+/', '', trim($barcode)) ?? '';
}

/**
 * Shared page footer with copyright (iFastNet-friendly plain HTML).
 *
 * @param string $extraHtml Optional safe HTML above the copyright line.
 */
function siteFooterHtml(string $extraHtml = ''): string
{
    $html = '<footer class="site-footer-bar">';
    if ($extraHtml !== '') {
        $html .= '<div class="site-footer-extra">' . $extraHtml . '</div>';
    }
    $html .= '<p class="copyright">Copyright &copy; 2026 Desmond Liew. All Rights Reserved.</p>';
    $html .= '</footer>';
    return $html;
}
