<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

/**
 * Live prices via CoinGecko, cached to the DB for 60s.
 * Falls back to last cached values, then to static placeholders, so the UI
 * always renders (mirrors the source site's "Price unavailable" behaviour).
 */
function get_prices(): array {
    require_once __DIR__ . '/db.php';
    $pdo = db();
    $cached = $pdo->query("SELECT v FROM settings WHERE k='prices'")->fetch();
    $tsRow  = $pdo->query("SELECT v FROM settings WHERE k='prices_ts'")->fetch();
    $ts = $tsRow ? (int)$tsRow['v'] : 0;

    if ($cached && (time() - $ts) < 60) {
        return json_decode($cached['v'], true) ?: [];
    }

    $ids = [];
    foreach ($GLOBALS['ASSETS'] as $a) $ids[] = $a['cg'];
    $url = 'https://api.coingecko.com/api/v3/simple/price?ids=' . implode(',', $ids)
         . '&vs_currencies=usd&include_24hr_change=true';

    $fresh = fetch_json($url);
    $prices = [];
    if (is_array($fresh)) {
        foreach ($GLOBALS['ASSETS'] as $sym => $meta) {
            if (isset($fresh[$meta['cg']]['usd'])) {
                $prices[$sym] = [
                    'usd'    => (float)$fresh[$meta['cg']]['usd'],
                    'change' => (float)($fresh[$meta['cg']]['usd_24h_change'] ?? 0),
                ];
            }
        }
    }

    if ($prices) {
        $pdo->prepare("INSERT OR REPLACE INTO settings(k,v) VALUES('prices',?)")->execute([json_encode($prices)]);
        $pdo->prepare("INSERT OR REPLACE INTO settings(k,v) VALUES('prices_ts',?)")->execute([(string)time()]);
        return $prices;
    }
    // fall back to last good cache
    if ($cached) return json_decode($cached['v'], true) ?: [];
    return []; // UI shows "Price unavailable"
}

function fetch_json(string $url) {
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 8,
            CURLOPT_USERAGENT => 'Vaultex/1.0',
            CURLOPT_HTTPHEADER => ['Accept: application/json'],
        ]);
        $res = curl_exec($ch);
        curl_close($ch);
        if ($res !== false) return json_decode($res, true);
    }
    $ctx = stream_context_create(['http' => ['timeout' => 8, 'header' => "User-Agent: Vaultex/1.0\r\n"]]);
    $res = @file_get_contents($url, false, $ctx);
    return $res !== false ? json_decode($res, true) : null;
}

function portfolio_value(array $balances, array $prices): float {
    $t = 0.0;
    foreach ($balances as $asset => $amt) {
        $p = $prices[$asset]['usd'] ?? ($asset === 'USDT' ? 1.0 : 0.0);
        $t += $amt * $p;
    }
    return $t;
}
