<?php
require_once __DIR__ . '/../inc/auth.php';
require_login();
if ($_SERVER['REQUEST_METHOD']==='POST'){ csrf_check(); unset($_SESSION['show_phrase']); }
redirect('/dashboard');
