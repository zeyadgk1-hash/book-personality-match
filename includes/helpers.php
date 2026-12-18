<?php
/**
 * Small general-purpose helpers: escaping, URLs, flash messages,
 * CSRF protection, rendering and formatting.
 */

// ---------- Escaping / strings ----------

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function str_len(string $s): int
{
    return function_exists('mb_strlen') ? mb_strlen($s, 'UTF-8') : strlen($s);
}

function str_cut(string $s, int $max): string
{
    return function_exists('mb_substr') ? mb_substr($s, 0, $max, 'UTF-8') : substr($s, 0, $max);
}

/** Trimmed string from a request array (never returns arrays). */
function req_str(array $src, string $key, int $max = 1000): string
{
    $v = $src[$key] ?? '';
    return is_string($v) ? str_cut(trim($v), $max) : '';
}

/** Raw string (not trimmed) - used for passwords. Arrays become ''. */
function req_raw(array $src, string $key, int $max = 200): string
{
    $v = $src[$key] ?? '';
    return is_string($v) ? str_cut($v, $max) : '';
}

/** Array of positive ints from a request value (checkbox groups). */
function req_int_list($value): array
{
    if (!is_array($value)) {
        return [];
    }
    $out = [];
    foreach ($value as $v) {
        if (is_scalar($v) && ctype_digit((string) $v) && (int) $v > 0) {
            $out[(int) $v] = (int) $v;
        }
    }
    return array_values($out);
}

// ---------- URLs / redirects ----------

/** Folder URL of the app (works in any sub-folder, also from /admin and /api). */
function base_url(): string
{
    static $base = null;
    if ($base === null) {
        $dir  = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
        $dir  = rtrim($dir, '/');
        $base = preg_replace('#/(admin|api)$#', '', $dir);
    }
    return $base;
}

function url(string $path = ''): string
{
    return base_url() . '/' . ltrim($path, '/');
}

function redirect(string $path)
{
    header('Location: ' . url($path));
    exit;
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

/** Path (relative to the app root) + query of the current request. */
function current_relative_url(): string
{
    $self = ltrim(substr($_SERVER['SCRIPT_NAME'] ?? '', strlen(base_url())), '/');
    $qs   = $_SERVER['QUERY_STRING'] ?? '';
    return $qs !== '' ? $self . '?' . $qs : $self;
}

/** Only allow redirects to local .php pages (prevents open redirects). */
function safe_next(?string $next, string $default): string
{
    if (is_string($next)
        && preg_match('#^[A-Za-z0-9_\-/]+\.php(\?[A-Za-z0-9_=&%.\-]*)?$#', $next)
        && strpos($next, '..') === false) {
        return $next;
    }
    return $default;
}

// ---------- Flash messages ----------

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'msg' => $message];
}

function pull_flashes(): array
{
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}

// ---------- CSRF ----------

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_verify(): void
{
    $sent = $_POST['csrf_token'] ?? '';
    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        abort(419, 'Your session expired', 'Please go back, refresh the page and try again.');
    }
}

// ---------- Rendering (views are separate from logic) ----------

function render(string $view, array $data = []): void
{
    extract($data, EXTR_SKIP);
    require ROOT_PATH . '/views/layout/header.php';
    require ROOT_PATH . '/views/' . $view . '.php';
    require ROOT_PATH . '/views/layout/footer.php';
}

/** Include a view fragment and echo it. */
function partial(string $view, array $data = []): void
{
    extract($data, EXTR_SKIP);
    require ROOT_PATH . '/views/' . $view . '.php';
}

/** Same as partial() but returns the HTML. */
function render_partial(string $view, array $data = []): string
{
    ob_start();
    partial($view, $data);
    return (string) ob_get_clean();
}

function abort(int $code, string $heading = '', string $message = ''): void
{
    $defaults = [
        403 => ['Access denied', 'You do not have permission to view this page.'],
        404 => ['Page not found', 'The page you are looking for does not exist or was moved.'],
        419 => ['Session expired', 'Please go back, refresh the page and try again.'],
    ];
    $d = $defaults[$code] ?? ['Something went wrong', 'Please try again later.'];
    http_response_code($code);
    render('errors/error', [
        'pageTitle' => $heading !== '' ? $heading : $d[0],
        'code'      => $code,
        'heading'   => $heading !== '' ? $heading : $d[0],
        'message'   => $message !== '' ? $message : $d[1],
    ]);
    exit;
}

// ---------- Pagination ----------

function paginate(int $total, int $page, int $perPage): array
{
    $pages = max(1, (int) ceil($total / max(1, $perPage)));
    $page  = max(1, min($page, $pages));
    return [
        'total'  => $total,
        'page'   => $page,
        'pages'  => $pages,
        'per'    => $perPage,
        'offset' => ($page - 1) * $perPage,
    ];
}

// ---------- Formatting ----------

function fmt_date(?string $ts): string
{
    return $ts ? date('M j, Y', strtotime($ts)) : '';
}

function fmt_rating($avg): string
{
    return $avg === null ? '–' : number_format((float) $avg, 1);
}

function initial(string $name): string
{
    $name = trim($name);
    if ($name === '') {
        return '?';
    }
    return function_exists('mb_strtoupper') ? mb_strtoupper(mb_substr($name, 0, 1, 'UTF-8'), 'UTF-8') : strtoupper($name[0]);
}

function stars_html($rating): string
{
    $r = max(0, min(5, (float) $rating));
    return '<span class="stars" style="--rating:' . round($r, 2) . '" role="img" aria-label="'
         . e(number_format($r, 1)) . ' out of 5 stars"></span>';
}

// ---------- Colors for generated book covers ----------

function valid_hex(string $c): bool
{
    return (bool) preg_match('/^#[0-9a-fA-F]{6}$/', $c);
}

function shade_hex(string $hex, float $f): string
{
    $hex = ltrim($hex, '#');
    $c   = [hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2))];
    foreach ($c as $i => $v) {
        $v = $f < 0 ? $v * (1 + $f) : $v + (255 - $v) * $f;
        $c[$i] = max(0, min(255, (int) round($v)));
    }
    return sprintf('#%02x%02x%02x', $c[0], $c[1], $c[2]);
}

function cover_style(string $hex): string
{
    if (!valid_hex($hex)) {
        $hex = '#8e3b46';
    }
    return 'background:linear-gradient(150deg,' . shade_hex($hex, 0.12) . ',' . shade_hex($hex, -0.45) . ');';
}

/** Escape % and _ for LIKE ... ESCAPE '!' */
function like_escape(string $s): string
{
    return str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $s);
}
