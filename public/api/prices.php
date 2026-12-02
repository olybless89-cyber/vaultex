<?php
require_once __DIR__ . '/../../inc/prices.php';
header('Content-Type: application/json');
header('Cache-Control: no-store');
echo json_encode(get_prices());
