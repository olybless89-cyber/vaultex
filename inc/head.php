<?php
/** Shared <head>. Expects optional $page_title, $page_desc. */
$page_title = $page_title ?? (BRAND_NAME . ' — Crypto Wallet | Send, Receive & Manage Crypto');
$page_desc  = $page_desc ?? BRAND_SHORTDESC;
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_title) ?></title>
<meta name="description" content="<?= e($page_desc) ?>">
<meta name="theme-color" content="<?= COLOR_BG ?>">
<link rel="icon" href="/assets/favicon.svg" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
<link rel="stylesheet" href="/css/style.css?v=3">
</head>
<body>
