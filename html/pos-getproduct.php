<?php
include 'db_connection.php';
header('Content-Type: application/json');

if (!isset($_GET['code'])) {
    echo json_encode(['error' => 'Missing product code']);
    exit;
}

$rawCode = strtoupper(trim($_GET['code']));

if (!is_numeric(substr($rawCode, 1))) {
    echo json_encode(['error' => 'Invalid product or bundle ID']);
    exit;
}

$type = substr($rawCode, 0, 1);
$id = intval(substr($rawCode, 1));

//nilagyan ko na ng prefix para madistinguish yung product at bundle
if ($type === 'P') {
    $stmt = $conn->prepare("SELECT prod_id, prod_name, prod_price, prod_qty, prod_brand FROM inventory WHERE prod_id = ? AND prod_status = 'Available'");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
        //laman ng json ng product lang
        echo json_encode([
            'id' => $product['prod_id'],
            'name' => $product['prod_name'],
            'brand' => $product['prod_brand'],
            'price' => $product['prod_price'],
            'stock' => $product['prod_qty'],
            'isBundle' => false,
            'type' => 'product'
        ]);
        exit;
    }
    echo json_encode(['error' => 'Product not available']);
    exit;
} elseif ($type === 'B') {
    $bundleStmt = $conn->prepare("
        SELECT bundle_id, bundle_name, bundle_discount 
        FROM bundles WHERE bundle_id = ? AND bundle_status = 'active'
    ");
    $bundleStmt->bind_param("i", $id);
    $bundleStmt->execute();
    $bundleResult = $bundleStmt->get_result();

    if ($bundleResult->num_rows > 0) {
        $bundle = $bundleResult->fetch_assoc();

        $itemsStmt = $conn->prepare("
            SELECT bi.prod_id, i.prod_name, i.prod_price, i.prod_qty AS stock, bi.qty
            FROM bundle_items bi
            JOIN inventory i ON bi.prod_id = i.prod_id
            WHERE bi.bundle_id = ?
        ");
        $itemsStmt->bind_param("i", $id);
        $itemsStmt->execute();
        $itemsResult = $itemsStmt->get_result();

        $bundleItems = [];
        $bundleTotalPrice = 0;
        $bundleTotalStock = PHP_INT_MAX; 
        $insufficientStock = false;

        while ($item = $itemsResult->fetch_assoc()) {
            $itemSubtotal = $item['prod_price'] * $item['qty'];
            $bundleTotalPrice += $itemSubtotal;

            $itemStock = floor($item['stock'] / $item['qty']);
            if ($itemStock < 1) {
                $insufficientStock = true;
            }
            $bundleTotalStock = min($bundleTotalStock, $itemStock);

            $bundleItems[] = [
                'id' => $item['prod_id'],
                'name' => $item['prod_name'],
                'price' => $item['prod_price'],
                'qty' => $item['qty']
            ];
        }

        if ($insufficientStock) {
            echo json_encode(['error' => 'One or more items in the bundle are out of stock']);
            exit;
        }

        $discount = $bundle['bundle_discount'];
        $discountAmount = ($bundleTotalPrice * ($discount / 100));
        $finalPrice = $bundleTotalPrice - $discountAmount;

        //data sa loob ng bundle
        echo json_encode([
            'id' => $bundle['bundle_id'],
            'name' => $bundle['bundle_name'],
            'brand' => '',
            'price' => round($finalPrice, 2),
            'stock' => $bundleTotalStock,
            'isBundle' => true,
            'bundleDiscount' => $discount,
            'bundleItems' => $bundleItems,
            'type' => 'bundle'
        ]);
        exit;
    }
    echo json_encode(['error' => 'Bundle not available']);
    exit;
} else {
    echo json_encode(['error' => 'Invalid code format']);
    exit;
}
