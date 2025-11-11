<?php

use Dotenv\Dotenv;

// Initial configs
function initEnv(): void
{
    Dotenv::createImmutable(BASE_PATH)->safeLoad();
}

// Debugs
function dump_die(mixed $var): void
{
    echo "<pre>";
    var_dump($var);
    echo "</pre>";
    exit();
}

// Views renderer
function view(string $path, array $attributes = []): void
{
    extract($attributes, EXTR_SKIP);

    require BASE_PATH . '/App/Views/html/head.php';
    require BASE_PATH . '/App/Views/' . $path;
    require BASE_PATH . '/App/Views/html/foot.php';
}

function view_template(string $template, string $content, array $attributes = []): void
{
    extract($attributes, EXTR_SKIP);

    require BASE_PATH . '/App/Views/html/head.php';
    require BASE_PATH . '/App/Views/templates/' . $template;
    require BASE_PATH . '/App/Views/html/foot.php';
}

// Session management
function session_init(): void
{
    session_save_path(BASE_PATH . '/tmp');

    session_set_cookie_params([
        'lifetime' => 60 * 60 * 24,
    ]);

    if (session_status() === PHP_SESSION_NONE) session_start();
}

function session_get(string $key): mixed
{
    return $_SESSION[$key] ?? null;
}

function session_store(string $key, mixed $value): void
{
    $_SESSION[$key] = $value;
}

function session_end(): void
{
    session_unset();
    session_destroy();
    setcookie(session_name(), '', time() - 3600, '/');
}

// Formatters

function formatDiscount(float $diskon): string
{
    return number_format($diskon) . '%';
}

function formatRupiah(float $nominal): string
{
    return 'Rp ' . number_format($nominal, 0, ',', '.');
}

function formatDate(string $tanggal, bool $withDay = false): string
{
    $format = $withDay ? 'D, d M Y' : 'd M Y';
    return date($format, strtotime($tanggal));
}


// Utilities
function html(string $str): string
{
    return htmlspecialchars($str, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
}

function is_authenticated(): bool
{
    return session_get('user_id') !== null;
}

function redirect(string $url): void
{
    header("Location: {$url}", true, 302);
    exit();
}
