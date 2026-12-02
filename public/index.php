<?php
require_once __DIR__ . '/../inc/config.php';
require_once __DIR__ . '/../inc/prices.php';
$prices = get_prices();
function pr($prices,$sym,$field='usd',$dec=2){
  if(!isset($prices[$sym])) return 'Price unavailable';
  if($field==='usd'){$v=$prices[$sym]['usd'];return '$'.number_format($v,$v<1?4:$dec);}
  $c=$prices[$sym]['change'];return ($c>=0?'+':'').number_format($c,2).'%';
}
$feat = [
  ['bx-transfer','Send and receive crypto','Receive crypto using the details provided in your wallet, send supported assets and follow each transfer from your transaction history.'],
  ['bx-lock-alt','Account access controls','Manage access to your account with password and passcode controls, and keep your recovery information private.'],
  ['bx-refresh','Asset swaps','Exchange supported assets within your wallet. Review the quoted rate and transaction details before confirming.'],
  ['bx-coin-stack','Supported assets and networks','View the assets available in your account and choose the appropriate network when sending or receiving cryptocurrency.'],
  ['bx-line-chart','Wallet activity','Review balances, transaction history and account updates in a clear, consistent interface.'],
  ['bx-bot','Optional trading bots','Explore trading bots as an additional service when available. Review the plan details separately from your everyday wallet activity.'],
];
$steps = [
  ['01','bx-user-plus','Create your account','Register with your email address, choose a password and complete any verification steps shown during setup.'],
  ['02','bx-wallet','Add funds','Select a supported asset and network, then follow the deposit instructions provided in your wallet.'],
  ['03','bx-transfer-alt','Send and receive crypto','Use your wallet to receive supported cryptocurrencies or send funds. Review the recipient, asset and network before confirming a transfer.'],
  ['04','bx-bell','Stay informed','Check your balances and transaction history, follow transfer progress and manage your wallet preferences.'],
];
$faqs = [
  ['How do I manage access to my account?','Set a strong password and a six-digit passcode during setup. You can update your password from your account settings and use your passcode when the wallet asks you to verify access. Keep your recovery information private at all times.'],
  ['Which cryptocurrencies do you support?','The wallet supports major assets including Bitcoin, Ethereum, Solana, BNB, XRP, Cardano, Polkadot and USDT. Always select the correct network when sending or receiving.'],
  ['Does the wallet offer additional services?','Optional trading bots are available as a separate service from your everyday wallet. Review the plan details before enabling any additional service.'],
  ['Where can I find fees and service requirements?','Applicable fees and network details are shown in your wallet before you confirm a transfer or swap. Review them carefully before continuing.'],
  ['What should I do if I cannot sign in?','Use the password reset option on the sign-in page, and make sure you are using your registered email address. Keep your recovery phrase safe in case you need it.'],
  ['How do I install the Android app?','The Android download will be published here when the release is available. You will download the APK, open the file and confirm the install on your Android device.'],
];
$page_title = BRAND_NAME.' — Crypto Wallet | Send, Receive & Manage Crypto';
require __DIR__ . '/../inc/head.php';
require __DIR__ . '/../inc/public_nav.php';
?>
<!-- HERO -->
<section class="hero">
  <div class="glow"></div>
  <div class="container hero-grid">
    <div>
      <span class="eyebrow"><span class="dot"></span> A crypto wallet for everyday use</span>
      <h1>Your crypto.<br><span>Your wallet.</span><br>Every day.</h1>
      <p class="lead">Store, send and receive supported cryptocurrencies. Keep your balances, transfers and wallet activity together in one place.</p>
      <div class="hero-actions">
        <a href="/register" class="btn btn-primary"><i class="bx bx-wallet"></i> Create an account</a>
        <a href="/login" class="btn btn-ghost">Sign In <i class="bx bx-right-arrow-alt"></i></a>
      </div>
      <div class="hero-mini">
        <div><div class="m-l g">Send</div><div class="m-s">Crypto transfers</div></div>
        <div><div class="m-l">Receive</div><div class="m-s">Wallet deposits</div></div>
        <div><div class="m-l">Manage</div><div class="m-s">Balances &amp; activity</div></div>
      </div>
    </div>
    <div class="mock">
      <div class="mock-top"><span>9:41 AM</span><span><i class="bx bx-wifi"></i> <i class="bx bx-signal-5"></i></span></div>
      <div class="mock-card">
        <div class="lbl">Example portfolio</div>
        <div class="val">$38,082.87</div>
        <div class="sub">Illustration valued at current market prices</div>
      </div>
      <div class="mock-actions">
        <div class="a"><i class="bx bx-up-arrow-alt"></i>Send</div>
        <div class="a"><i class="bx bx-down-arrow-alt"></i>Receive</div>
        <div class="a"><i class="bx bx-refresh"></i>Swap</div>
        <div class="a"><i class="bx bx-list-ul"></i>Activity</div>
      </div>
      <div style="color:var(--muted);font-size:.8rem;margin:6px 2px">Assets</div>
      <?php foreach([['BTC','0.48 BTC'],['ETH','3.72 ETH'],['SOL','42.5 SOL']] as $row): $m=$GLOBALS['ASSETS'][$row[0]]; ?>
      <div class="asset-row">
        <div class="ic"><?= $m['glyph'] ?></div>
        <div class="nm"><b><?= $m['name'] ?></b><small><?= $row[1] ?></small></div>
        <div class="pr"><span data-price="<?= $row[0] ?>"><?= pr($prices,$row[0]) ?></span>
          <small class="<?= (($prices[$row[0]]['change']??0)>=0)?'up':'down' ?>" data-change="<?= $row[0] ?>"><?= pr($prices,$row[0],'change') ?></small></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- TICKER -->
<div class="ticker">
  <div class="ticker-track">
    <?php for($k=0;$k<2;$k++): foreach($GLOBALS['ASSETS'] as $sym=>$m): ?>
      <span class="ticker-item"><span class="g"><?= $m['glyph'] ?></span> <?= $sym ?>
        <b data-price="<?= $sym ?>"><?= pr($prices,$sym) ?></b>
        <span class="<?= (($prices[$sym]['change']??0)>=0)?'up':'down' ?>" data-change="<?= $sym ?>"><?= pr($prices,$sym,'change') ?></span></span>
    <?php endforeach; endfor; ?>
  </div>
</div>

<!-- FEATURES -->
<section class="section" id="features">
  <div class="container">
    <div class="sec-head">
      <span class="tag"><i class="bx bx-grid-alt"></i> Features</span>
      <h2>Manage your<br>digital assets.</h2>
      <p>The essentials for your crypto: supported assets, wallet transfers, balance tracking and account controls.</p>
    </div>
    <div class="grid grid-3">
      <?php foreach($feat as $f): ?>
      <div class="card"><div class="ci"><i class="bx <?= $f[0] ?>"></i></div>
        <h3><?= e($f[1]) ?></h3><p><?= e($f[2]) ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- STEPS -->
<section class="section" style="background:var(--bg-2)">
  <div class="container">
    <div class="sec-head">
      <span class="tag"><i class="bx bx-rocket"></i> Getting started</span>
      <h2>From account setup<br>to everyday use</h2>
      <p>Set up your wallet, add supported crypto and manage everyday transfers.</p>
    </div>
    <div class="grid grid-4">
      <?php foreach($steps as $s): ?>
      <div class="card"><div class="step-n"><?= $s[0] ?></div><div class="ci"><i class="bx <?= $s[1] ?>"></i></div>
        <h3><?= e($s[2]) ?></h3><p><?= e($s[3]) ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- MARKETS -->
<section class="section" id="markets">
  <div class="container">
    <div class="sec-head">
      <span class="tag"><i class="bx bx-line-chart"></i> Market overview</span>
      <h2>The latest available<br>crypto prices</h2>
      <p>Follow selected cryptocurrencies and price movements using automatically refreshed market data.</p>
    </div>
    <div class="mkt">
      <?php foreach(['BTC','ETH','SOL','BNB'] as $sym): $m=$GLOBALS['ASSETS'][$sym]; $up=(($prices[$sym]['change']??0)>=0); ?>
      <div class="mkt-card">
        <div class="row">
          <div class="coin"><div class="ic"><?= $m['glyph'] ?></div><div><b><?= $m['name'] ?></b><small><?= $sym ?></small></div></div>
          <span class="pill <?= $up?'up':'down' ?>" data-change="<?= $sym ?>"><?= pr($prices,$sym,'change') ?></span>
        </div>
        <div class="price" data-price="<?= $sym ?>"><?= pr($prices,$sym) ?></div>
        <div class="hint">Prices update automatically</div>
      </div>
      <?php endforeach; ?>
    </div>
    <div style="margin-top:28px"><a href="/discover" class="btn btn-ghost"><i class="bx bx-compass"></i> Explore markets</a></div>
  </div>
</section>

<!-- WALLET SERVICES -->
<section class="section" id="wallet-services" style="background:var(--bg-2)">
  <div class="container split">
    <div>
      <span class="tag"><i class="bx bx-wallet"></i> Wallet services</span>
      <h2>Everyday crypto.<br>One wallet.</h2>
      <p class="muted" style="margin-top:1rem"><?= e(BRAND_NAME) ?> brings your supported assets and transaction history together, so you can manage the crypto you receive, send and hold.</p>
      <ul class="check-list">
        <li><i class="bx bx-check-circle"></i> Supported assets and network details</li>
        <li><i class="bx bx-check-circle"></i> Send and receive options in your wallet</li>
        <li><i class="bx bx-check-circle"></i> Balances and transaction history</li>
        <li><i class="bx bx-check-circle"></i> Password, passcode and account preferences</li>
      </ul>
      <a href="/register" class="btn btn-primary"><i class="bx bx-wallet"></i> Create your wallet account</a>
    </div>
    <div>
      <?php
      $svc=[['bx-down-arrow-circle','Receive crypto','Choose a supported asset and network.','Find your receiving details in the wallet and check the network before making a deposit.'],
            ['bx-up-arrow-circle','Send crypto','Review the details before you confirm.','Choose the asset and recipient, review the amount and fees, then follow the transfer status in your wallet.'],
            ['bx-list-ul','Track wallet activity','Your transfers and balances in one view.','Review transaction history, check balances and stay informed about activity across your supported assets.']];
      foreach($svc as $s): ?>
      <div class="svc"><div class="t"><div class="ic"><i class="bx <?= $s[0] ?>"></i></div><div><b><?= e($s[1]) ?></b><small><?= e($s[2]) ?></small></div></div>
        <p><?= e($s[3]) ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- SECURITY -->
<section class="section" id="security">
  <div class="container split">
    <div class="grid grid-2" style="gap:14px">
      <?php foreach([['bx-key','Password'],['bx-lock-alt','Passcode'],['bx-shield-quarter','Recovery'],['bx-pulse','Activity']] as $c): ?>
      <div class="card" style="text-align:center"><div class="ci" style="margin:0 auto 1rem"><i class="bx <?= $c[0] ?>"></i></div><b><?= $c[1] ?></b></div>
      <?php endforeach; ?>
    </div>
    <div>
      <span class="tag"><i class="bx bx-shield"></i> Security</span>
      <h2>Clear controls.<br>Informed account access.</h2>
      <p class="muted" style="margin-top:1rem">Understand your account controls, keep your sign-in information private and review activity regularly.</p>
      <?php
      $sec=[['bx-key','Password protection','Use a strong, unique password to access your account. Update it through your account settings when needed.'],
            ['bx-lock-alt','Passcode verification','Set a six-digit passcode during setup and use it when your wallet asks you to verify access.'],
            ['bx-pulse','Account activity','Review transaction history and account notifications so you can stay informed about activity in your wallet.'],
            ['bx-shield-quarter','Recovery information','Store your recovery phrase privately and follow the recovery instructions available for your account.']];
      foreach($sec as $s): ?>
      <div style="display:flex;gap:1rem;margin-top:1.3rem">
        <div class="ci" style="flex:none"><i class="bx <?= $s[0] ?>"></i></div>
        <div><h4 style="margin-bottom:.3rem"><?= e($s[1]) ?></h4><p class="muted" style="font-size:.92rem"><?= e($s[2]) ?></p></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- FAQ -->
<section class="section" id="faq" style="background:var(--bg-2)">
  <div class="container" style="max-width:860px">
    <div class="sec-head" style="margin:0 auto 40px;text-align:center">
      <span class="tag"><i class="bx bx-help-circle"></i> FAQ</span>
      <h2>Answers before<br>you get started</h2>
      <p>Learn about account setup, supported services and managing access to your wallet.</p>
    </div>
    <?php foreach($faqs as $q): ?>
    <div class="faq-item">
      <button class="faq-q"><?= e($q[0]) ?> <i class="bx bx-plus"></i></button>
      <div class="faq-a"><p><?= e($q[1]) ?></p></div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- CTA -->
<section class="section">
  <div class="container">
    <div class="cta">
      <span class="tag"><i class="bx bx-rocket"></i> Get started</span>
      <h2>Your wallet.<br>Your next step.</h2>
      <p class="muted" style="margin-top:1rem;max-width:34rem;margin-left:auto;margin-right:auto">Create your <?= e(BRAND_NAME) ?> wallet account to receive crypto, send supported assets and manage your balances.</p>
      <div class="btn-row">
        <a href="/register" class="btn btn-primary"><i class="bx bx-wallet"></i> Create an account</a>
        <a href="/login" class="btn btn-ghost">Sign in to your account</a>
      </div>
    </div>
  </div>
</section>

<!-- ANDROID -->
<section class="section" style="background:var(--bg-2)">
  <div class="container">
    <div class="android">
      <div>
        <span class="tag"><i class="bx bxl-android"></i> The Android app</span>
        <h2>Your wallet.<br>Ready to go with you.</h2>
        <p class="muted" style="margin-top:1rem">Take your <?= e(BRAND_NAME) ?> crypto wallet with you. Send and receive supported assets, check balances and review transfers on Android.</p>
        <div class="status-box"><i class="bx bxl-android" style="color:var(--accent);font-size:1.4rem"></i> <span><?= e(BRAND_NAME) ?> for Android — <b>Download coming soon</b></span></div>
        <p class="muted" style="font-size:.9rem">The Android download will be available here when the app release is published.</p>
        <ol class="steps-num" style="margin-top:1.2rem">
          <li><span>1</span> Download the APK</li>
          <li><span>2</span> Open the downloaded file</li>
          <li><span>3</span> Confirm Install on Android</li>
        </ol>
      </div>
      <div class="phone">
        <div class="pb"><?= e(BRAND_NAME) ?></div>
        <div class="pt">Your crypto.<br>On Android.</div>
        <div class="pr"><i class="bx bx-wallet"></i> Wallet overview <i class="bx bx-chevron-right" style="margin-left:auto"></i></div>
        <div class="pr"><i class="bx bx-list-ul"></i> Activity <i class="bx bx-chevron-right" style="margin-left:auto"></i></div>
        <div class="pr"><i class="bx bx-cog"></i> Account controls <i class="bx bx-chevron-right" style="margin-left:auto"></i></div>
        <div style="color:var(--muted);font-size:.8rem;margin-top:1rem">Android app</div>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/../inc/footer.php'; ?>
