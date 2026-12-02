<?php
require_once __DIR__ . '/../inc/config.php';
require_once __DIR__ . '/../inc/prices.php';
$prices = get_prices();
$page_title = 'Markets — ' . BRAND_NAME;
require __DIR__ . '/../inc/head.php';
require __DIR__ . '/../inc/public_nav.php';
?>
<section class="section">
  <div class="container">
    <div class="sec-head">
      <span class="tag"><i class="bx bx-compass"></i> Discover</span>
      <h2>Market overview</h2>
      <p>Follow supported cryptocurrencies and price movements using automatically refreshed market data.</p>
    </div>
    <div class="panel" style="padding:0;overflow:hidden">
      <table class="table">
        <thead><tr><th>Asset</th><th>Price</th><th>24h change</th><th style="text-align:right">Action</th></tr></thead>
        <tbody>
        <?php foreach($GLOBALS['ASSETS'] as $sym=>$m):
          $has=isset($prices[$sym]); $up=(($prices[$sym]['change']??0)>=0); ?>
          <tr>
            <td><div class="coin" style="display:flex;align-items:center;gap:10px">
              <div class="ic" style="width:38px;height:38px;border-radius:50%;background:var(--panel-3);display:grid;place-items:center;color:var(--accent);font-weight:700"><?= $m['glyph'] ?></div>
              <div><b><?= $m['name'] ?></b><small style="display:block;color:var(--muted)"><?= $sym ?></small></div></div></td>
            <td data-price="<?= $sym ?>"><?= $has ? '$'.number_format($prices[$sym]['usd'],$prices[$sym]['usd']<1?4:2) : 'Price unavailable' ?></td>
            <td class="<?= $up?'up':'down' ?>" data-change="<?= $sym ?>"><?= $has ? (($up?'+':'').number_format($prices[$sym]['change'],2).'%') : '—' ?></td>
            <td style="text-align:right"><a href="/register" class="btn btn-sm btn-ghost">Open wallet</a></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <p class="muted" style="margin-top:1rem;font-size:.85rem">Prices refresh automatically from public market data. Figures are indicative.</p>
  </div>
</section>
<?php require __DIR__ . '/../inc/footer.php'; ?>
