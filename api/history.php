<?php
require_once '../src/TimeTravelCache.php';
$cache = new TimeTravelCache();
$key = $_GET['key'] ?? '';
header('Content-Type: application/json');
echo json_encode(['history' => $cache->getHistory($key) ?? []]);
