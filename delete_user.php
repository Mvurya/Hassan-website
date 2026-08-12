<?php
require_once __DIR__ . '/db_connect.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: users.php?status=Invalid user ID.');
    exit;
}

try {
    $conn = get_db_connection(true);
} catch (RuntimeException $e) {
    die('Database error: ' . htmlspecialchars($e->getMessage()));
}

$stmt = $conn->prepare('DELETE FROM users WHERE id = ?');
if (!$stmt) {
    $conn->close();
    header('Location: users.php?status=Could not prepare delete statement.');
    exit;
}

$stmt->bind_param('i', $id);
$stmt->execute();
$stmt->close();
$conn->close();

header('Location: users.php?status=User deleted successfully.');
exit;
