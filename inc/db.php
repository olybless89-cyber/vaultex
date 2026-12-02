<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;
    $pdo = new PDO('sqlite:' . DB_PATH);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA journal_mode = WAL;');
    $pdo->exec('PRAGMA foreign_keys = ON;');
    migrate($pdo);
    return $pdo;
}

function migrate(PDO $pdo): void {
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        email TEXT NOT NULL UNIQUE,
        password_hash TEXT NOT NULL,
        passcode_hash TEXT,
        recovery_phrase TEXT,
        is_admin INTEGER NOT NULL DEFAULT 0,
        status TEXT NOT NULL DEFAULT 'active',
        created_at TEXT NOT NULL DEFAULT (datetime('now'))
    )");
    $pdo->exec("CREATE TABLE IF NOT EXISTS balances (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        asset TEXT NOT NULL,
        amount REAL NOT NULL DEFAULT 0,
        UNIQUE(user_id, asset),
        FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
    )");
    $pdo->exec("CREATE TABLE IF NOT EXISTS transactions (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        type TEXT NOT NULL,            -- send | receive | swap | deposit | bot
        asset TEXT,
        amount REAL NOT NULL DEFAULT 0,
        to_asset TEXT,
        to_amount REAL,
        address TEXT,
        network TEXT,
        status TEXT NOT NULL DEFAULT 'completed', -- pending | completed | declined
        note TEXT,
        created_at TEXT NOT NULL DEFAULT (datetime('now')),
        FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
    )");
    $pdo->exec("CREATE TABLE IF NOT EXISTS deposit_addresses (
        asset TEXT PRIMARY KEY,
        network TEXT,
        address TEXT
    )");
    $pdo->exec("CREATE TABLE IF NOT EXISTS settings (k TEXT PRIMARY KEY, v TEXT)");

    $pdo->exec("CREATE TABLE IF NOT EXISTS cards (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        type TEXT NOT NULL,            -- virtual | physical
        currency TEXT NOT NULL,        -- USD | NGN
        brand TEXT NOT NULL DEFAULT 'Visa',
        masked TEXT,                   -- shown once active, e.g. 4921 •••• •••• 7043
        holder TEXT,
        expiry TEXT,
        status TEXT NOT NULL DEFAULT 'pending', -- pending | active | declined
        created_at TEXT NOT NULL DEFAULT (datetime('now')),
        FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
    )");

    // Extra columns on transactions for fiat sell payouts (added if missing)
    foreach ([
        'fiat_amount REAL', 'fiat_currency TEXT',
        'bank_name TEXT', 'account_number TEXT', 'account_name TEXT',
    ] as $col) {
        $name = explode(' ', $col)[0];
        $has = false;
        foreach ($pdo->query("PRAGMA table_info(transactions)") as $c) { if ($c['name'] === $name) { $has = true; break; } }
        if (!$has) $pdo->exec("ALTER TABLE transactions ADD COLUMN $col");
    }

    // Seed settings defaults
    $pdo->exec("INSERT OR IGNORE INTO settings(k,v) VALUES('ngn_rate','1600')");       // USD -> NGN
    $pdo->exec("INSERT OR IGNORE INTO settings(k,v) VALUES('card_fee_usdt','5')");      // card issuance fee
    $pdo->exec("INSERT OR IGNORE INTO settings(k,v) VALUES('sell_fee_pct','1.5')");     // sell fee %

    // Seed deposit addresses (demo)
    $count = (int)$pdo->query("SELECT COUNT(*) c FROM deposit_addresses")->fetch()['c'];
    if ($count === 0) {
        $seed = [
            ['BTC','Bitcoin','bc1qvltx0demo9q8a7s6d5f4g3h2j1k0l9m8n7b6v5'],
            ['ETH','ERC20','0xVaUltEx000Demo1111222233334444555566667'],
            ['SOL','Solana','VLTX9DemoSo1anaAddr3ss4Examp1e5Xyz6Qwe7'],
            ['BNB','BEP20','0xVltxBNBdemo8888999900001111222233334444'],
            ['XRP','Ripple','rVaUltEx000DemoXRPaddr3ssExamp1eQwe'],
            ['ADA','Cardano','addr1vltxdemo0cardanoaddressexamplexyz00'],
            ['DOT','Polkadot','1VltxDemoPolkadotAddressExampleQwe123'],
            ['USDT','TRC20','TVltxUSDTdemoTronAddr3ssExamp1e000Xyz'],
        ];
        $st = $pdo->prepare("INSERT INTO deposit_addresses(asset,network,address) VALUES(?,?,?)");
        foreach ($seed as $r) $st->execute($r);
    }

    // Seed an admin account on first run
    $admins = (int)$pdo->query("SELECT COUNT(*) c FROM users WHERE is_admin=1")->fetch()['c'];
    if ($admins === 0) {
        $email = getenv('ADMIN_EMAIL') ?: 'admin@vaultex.app';
        $pass  = getenv('ADMIN_PASSWORD') ?: 'ChangeMe!2026';
        $st = $pdo->prepare("INSERT OR IGNORE INTO users(name,email,password_hash,passcode_hash,is_admin,status)
                             VALUES(?,?,?,?,1,'active')");
        $st->execute(['Administrator', $email, password_hash($pass, PASSWORD_DEFAULT), password_hash('000000', PASSWORD_DEFAULT)]);
    }
}

/* ---- balance + asset helpers ---- */
function ensure_balances(int $userId): void {
    $pdo = db();
    $st = $pdo->prepare("INSERT OR IGNORE INTO balances(user_id,asset,amount) VALUES(?,?,0)");
    foreach (array_keys($GLOBALS['ASSETS']) as $a) $st->execute([$userId, $a]);
}
function get_balances(int $userId): array {
    ensure_balances($userId);
    $st = db()->prepare("SELECT asset, amount FROM balances WHERE user_id=?");
    $st->execute([$userId]);
    $out = [];
    foreach ($st as $r) $out[$r['asset']] = (float)$r['amount'];
    return $out;
}
function adjust_balance(int $userId, string $asset, float $delta): void {
    ensure_balances($userId);
    $st = db()->prepare("UPDATE balances SET amount = amount + ? WHERE user_id=? AND asset=?");
    $st->execute([$delta, $userId, $asset]);
}
function set_balance(int $userId, string $asset, float $amount): void {
    ensure_balances($userId);
    $st = db()->prepare("UPDATE balances SET amount=? WHERE user_id=? AND asset=?");
    $st->execute([$amount, $userId, $asset]);
}

/* ---- settings helpers ---- */
function get_setting(string $k, $default = null) {
    $st = db()->prepare("SELECT v FROM settings WHERE k=?");
    $st->execute([$k]);
    $r = $st->fetch();
    return $r ? $r['v'] : $default;
}
function set_setting(string $k, string $v): void {
    db()->prepare("INSERT OR REPLACE INTO settings(k,v) VALUES(?,?)")->execute([$k, $v]);
}
function ngn_rate(): float { return (float)get_setting('ngn_rate', '1600'); }
