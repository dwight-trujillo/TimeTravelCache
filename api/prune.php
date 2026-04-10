<?php
require_once '../src/TimeTravelCache.php';
$data = json_decode(file_get_contents('php://input'), true);
$cache = new TimeTravelCache();
$removed = $cache->clearHistoryBeforeTimestamp($data['key'], $data['beforeTimestamp']);
header('Content-Type: application/json');
echo json_encode(['removed' => $removed]);
