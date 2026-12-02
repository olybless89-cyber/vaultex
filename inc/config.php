<?php
/**
 * Vaultex — central configuration.
 * Rebranded build. Change BRAND_* values here to re-skin the whole app.
 */
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['lifetime' => 0, 'httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

// ---- Brand ----------------------------------------------------------------
define('BRAND_NAME',      'Vaultex');
define('BRAND_TAGLINE',   'Your crypto. Your wallet. Every day.');
define('BRAND_SHORTDESC', 'A crypto wallet for storing, sending, receiving and managing supported digital assets.');
define('BRAND_EMAIL',     'support@vaultex.app');
define('BRAND_YEAR',      date('Y'));

// Colours (kept identical to the source design: dark base + neon-green accent)
define('COLOR_BG',     '#0d0e0f');
define('COLOR_ACCENT', '#00ff85');

// ---- Paths ----------------------------------------------------------------
define('BASE_PATH', dirname(__DIR__));
// Persistent data dir: use the Render disk mount when present, else local ./data
$dataDir = getenv('VAULTEX_DATA_DIR');
if (!$dataDir) {
    $dataDir = is_dir('/var/data') && is_writable('/var/data') ? '/var/data' : BASE_PATH . '/data';
}
if (!is_dir($dataDir)) { @mkdir($dataDir, 0775, true); }
define('DATA_DIR', $dataDir);
define('DB_PATH', DATA_DIR . '/vaultex.sqlite');

// ---- Supported assets -----------------------------------------------------
// id => [name, symbol, coingecko-id, glyph]
$GLOBALS['ASSETS'] = [
    'BTC'  => ['name' => 'Bitcoin',  'symbol' => 'BTC',  'cg' => 'bitcoin',      'glyph' => '₿'],
    'ETH'  => ['name' => 'Ethereum', 'symbol' => 'ETH',  'cg' => 'ethereum',     'glyph' => 'Ξ'],
    'SOL'  => ['name' => 'Solana',   'symbol' => 'SOL',  'cg' => 'solana',       'glyph' => '◎'],
    'BNB'  => ['name' => 'BNB',      'symbol' => 'BNB',  'cg' => 'binancecoin',  'glyph' => 'B'],
    'XRP'  => ['name' => 'XRP',      'symbol' => 'XRP',  'cg' => 'ripple',       'glyph' => 'X'],
    'ADA'  => ['name' => 'Cardano',  'symbol' => 'ADA',  'cg' => 'cardano',      'glyph' => 'A'],
    'DOT'  => ['name' => 'Polkadot', 'symbol' => 'DOT',  'cg' => 'polkadot',     'glyph' => 'D'],
    'USDT' => ['name' => 'Tether',   'symbol' => 'USDT', 'cg' => 'tether',       'glyph' => '$'],
];

// ---- Helpers --------------------------------------------------------------
function e(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function base_url(): string {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    return $scheme . '://' . $host;
}

function redirect(string $path): void { header('Location: ' . $path); exit; }

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(32)); }
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'; }
function csrf_check(): void {
    if (($_POST['csrf'] ?? '') !== ($_SESSION['csrf'] ?? null)) {
        http_response_code(400); exit('Invalid request token.');
    }
}

function money(float $n): string { return '$' . number_format($n, 2); }
function flash(string $msg = null): ?string {
    if ($msg !== null) { $_SESSION['flash'] = $msg; return null; }
    $m = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $m;
}
