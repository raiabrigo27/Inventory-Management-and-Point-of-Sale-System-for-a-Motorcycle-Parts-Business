<?php
include 'db_connection.php';

if ($_GET['action'] === 'get_bundles') {
    $bundles = [];

    $stmt = $conn->prepare("
        SELECT b.bundle_id, b.bundle_name, b.bundle_discount, b.bundle_status, b.created_at,
               bi.prod_id, bi.qty, p.prod_name
        FROM bundles b
        LEFT JOIN bundle_items bi ON b.bundle_id = bi.bundle_id
        LEFT JOIN inventory p ON bi.prod_id = p.prod_id
        ORDER BY b.bundle_id
    ");
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $id = $row['bundle_id'];
        if (!isset($bundles[$id])) {
            $bundles[$id] = [
                'bundle_id' => $row['bundle_id'],
                'bundle_name' => $row['bundle_name'],
                'bundle_discount' => $row['bundle_discount'],
                'bundle_status' => $row['bundle_status'],
                'created_at' => $row['created_at'],
                'items' => []
            ];
        }

        if ($row['prod_id']) {
            $bundles[$id]['items'][] = [
                'prod_id' => $row['prod_id'],
                'prod_name' => $row['prod_name'],
                'qty' => $row['qty']
            ];
        }
    }

    echo json_encode(array_values($bundles));
}
?>
