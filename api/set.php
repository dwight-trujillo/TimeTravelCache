<?php
require_once '../src/TimeTravelCache.php';
$cache = new TimeTravelCache();
$key = $_POST['key'] ?? '';
$value = $_POST['value'] ?? null;
$cache->set($key, $value);
header('Location: ../examples/dashboard.html');
