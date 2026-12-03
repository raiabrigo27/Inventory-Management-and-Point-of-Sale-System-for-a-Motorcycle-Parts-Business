<?php
require 'db_connection.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$id = $data['id'] ?? null;

if (!$id) {
    echo json_encode(['success' => false, 'error' => 'No ID provided']);
    exit;
}

$conn->query("DELETE FROM bundle_items WHERE bundle_id = $id");

$deleted = $conn->query("DELETE FROM bundles WHERE bundle_id = $id");

echo json_encode(['success' => $deleted]);

?>
