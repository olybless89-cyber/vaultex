<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';

function current_user(): ?array {
    if (empty($_SESSION['uid'])) return null;
    static $cache = null;
    if ($cache && $cache['id'] === $_SESSION['uid']) return $cache;
    $st = db()->prepare("SELECT * FROM users WHERE id=?");
    $st->execute([$_SESSION['uid']]);
    $u = $st->fetch();
    $cache = $u ?: null;
    return $cache;
}

function require_login(): array {
    $u = current_user();
    if (!$u) redirect('/login');
    if ($u['status'] !== 'active') { session_destroy(); redirect('/login?suspended=1'); }
    return $u;
}

function require_admin(): array {
    $u = current_user();
    if (!$u || (int)$u['is_admin'] !== 1) redirect('/admin/login');
    return $u;
}

function login_user(array $u): void {
    session_regenerate_id(true);
    $_SESSION['uid'] = (int)$u['id'];
}

function logout_user(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

/** BIP39-style demo recovery phrase (12 words). */
function generate_recovery_phrase(): string {
    $words = ['anchor','bridge','cactus','dolphin','ember','falcon','granite','harbor','island','jaguar',
        'kernel','lagoon','meadow','nebula','orchid','pebble','quartz','ripple','summit','timber',
        'umbra','velvet','willow','xenon','yonder','zephyr','amber','basalt','cobalt','driftwood',
        'echo','fjord','glacier','horizon','indigo','juniper'];
    $pick = [];
    for ($i = 0; $i < 12; $i++) $pick[] = $words[random_int(0, count($words) - 1)];
    return implode(' ', $pick);
}
