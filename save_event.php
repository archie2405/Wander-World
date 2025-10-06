<?php
session_start();
require_once __DIR__ . '/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
  http_response_code(401);
  echo json_encode(['error' => 'unauthorized']);
  exit;
}

$raw = file_get_contents('php://input');
$payload = json_decode($raw, true);
if (!is_array($payload)) {
  http_response_code(400);
  echo json_encode(['error' => 'invalid_json']);
  exit;
}

$eventType = isset($payload['event_type']) ? trim($payload['event_type']) : '';
$eventData = isset($payload['event_payload']) ? $payload['event_payload'] : null;
if ($eventType === '') {
  http_response_code(400);
  echo json_encode(['error' => 'missing_event_type']);
  exit;
}

$mysqli = db_get_connection();
$stmt = $mysqli->prepare('INSERT INTO events(user_id, event_type, event_payload) VALUES(?,?,?)');
if (!$stmt) {
  http_response_code(500);
  echo json_encode(['error' => 'db_prepare_failed']);
  exit;
}
$userId = (int)$_SESSION['user_id'];
$eventJson = $eventData !== null ? json_encode($eventData, JSON_UNESCAPED_UNICODE) : null;
$stmt->bind_param('iss', $userId, $eventType, $eventJson);
if (!$stmt->execute()) {
  http_response_code(500);
  echo json_encode(['error' => 'db_execute_failed']);
  exit;
}
$stmt->close();
$insertId = $mysqli->insert_id;
$mysqli->close();

echo json_encode(['ok' => true, 'id' => $insertId]);
?>


