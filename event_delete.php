<?php
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: events_list.php');
  exit;
}

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) { header('Location: events_list.php'); exit; }

$mysqli = db_get_connection();
$stmt = $mysqli->prepare('DELETE FROM site_events WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$stmt->close();
$mysqli->close();

header('Location: events_list.php');
exit;
?>


