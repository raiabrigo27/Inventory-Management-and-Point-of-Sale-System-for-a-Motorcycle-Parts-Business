<?php
include 'db_connection.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

$id = $data['id'] ?? null;
$name = $data['name'];
$discount = $data['discount'];
$product_ids = $data['products'];

if (!$name || !$discount || empty($product_ids)) {
    echo json_encode(['success' => false, 'error' => 'Missing fields']);
    exit;
}

if ($id) {
    $stmt = $conn->prepare("UPDATE bundles SET bundle_name=?, bundle_discount=? WHERE bundle_id=?");
    $stmt->bind_param("sii", $name, $discount, $id);
    $stmt->execute();

    $conn->query("DELETE FROM bundle_items WHERE bundle_id=$id");

    foreach ($product_ids as $prod_id) {
        $conn->query("INSERT INTO bundle_items (bundle_id, prod_id, qty) VALUES ($id, $prod_id, 1)");
    }
} else {
    $stmt = $conn->prepare("INSERT INTO bundles (bundle_name, bundle_discount, bundle_status, created_at) VALUES (?, ?, 'active', NOW())");
    $stmt->bind_param("si", $name, $discount);
    $stmt->execute();
    $new_id = $conn->insert_id;

    foreach ($product_ids as $prod_id) {
        $conn->query("INSERT INTO bundle_items (bundle_id, prod_id, qty) VALUES ($new_id, $prod_id, 1)");
    }
}

echo json_encode(['success' => true]);
