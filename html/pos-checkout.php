<?php
header('Content-Type: application/json');
include 'db_connection.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || empty($data['cart'])) {
    echo json_encode(['success' => false, 'message' => 'Cart is empty.']);
    exit;
}
//mga laman ng data na ichecheckout
$date = $data['date'];
$transaction_number = $data['transaction_number'];
$sales_id = $data['sales_no'];
$cart = $data['cart'];
$discount = $data['discount'] ?? 0;
$amount_due = $data['amount_due'] ?? 0;
$payment_method = $data['payment_method'] ?? 'Cash';
$remarks = 'N/A';
$payment_amount = $data['payment_amount'] ?? 0;
$change_amount = $data['change_amount'] ?? 0;

mysqli_begin_transaction($conn);

try {
    $stmt = mysqli_prepare($conn, 
        "INSERT INTO transactions (transaction_number, total_amount, payment_method, remarks, payment_amount, change_amount) 
        VALUES (?, ?, ?, ?, ?, ?)"
    );

    mysqli_stmt_bind_param($stmt, "sssddd", 
        $transaction_number, 
        $amount_due,
        $payment_method, 
        $remarks,
        $payment_amount,
        $change_amount
    );

    mysqli_stmt_execute($stmt);
    $transaction_id = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);

    $stmtSales = mysqli_prepare($conn, 
        "INSERT INTO sales (transaction_id, prod_id, quantity, unit_price, discount) 
         VALUES (?, ?, ?, ?, ?)"
    );
    $stmtUpdateStock = mysqli_prepare($conn, 
        "UPDATE inventory SET prod_qty = prod_qty - ? WHERE prod_id = ?"
    );

    foreach ($cart as $item) {
        if (isset($item['bundleItems']) && !empty($item['bundleItems'])) {
            foreach ($item['bundleItems'] as $bundleItem) {
                if (!isset($bundleItem['id']) || $bundleItem['id'] === null) {
                    echo json_encode(['success' => false, 'message' => 'Missing prod_id for bundle item']);
                    exit; 
                }
                $prod_id = $bundleItem['id'];
                $prod_qty = $bundleItem['quantity'] ?? 1; 
                $prod_price = $bundleItem['price'];
                $prod_discount = $bundleItem['discount'] ?? 0;
    
                mysqli_stmt_bind_param($stmtSales, "iiidd", 
                    $transaction_id, $prod_id, $prod_qty, $prod_price, $prod_discount
                );
                mysqli_stmt_execute($stmtSales);
    
                mysqli_stmt_bind_param($stmtUpdateStock, "ii", $prod_qty, $prod_id);
                mysqli_stmt_execute($stmtUpdateStock);
            }
        } else {
            if (!isset($item['id']) || $item['id'] === null) {
                echo json_encode(['success' => false, 'message' => 'Missing prod_id for product item']);
                exit; 
            }
            $prod_id = $item['id'];
            $prod_qty = $item['quantity'] ?? 1;
            $prod_price = $item['price'];
            $prod_discount = $item['discount'] ?? 0;
    
            mysqli_stmt_bind_param($stmtSales, "iiidd", 
                $transaction_id, $prod_id, $prod_qty, $prod_price, $prod_discount
            );
            mysqli_stmt_execute($stmtSales);
    
            mysqli_stmt_bind_param($stmtUpdateStock, "ii", $prod_qty, $prod_id);
            mysqli_stmt_execute($stmtUpdateStock);
        }
    }
    
    mysqli_stmt_close($stmtSales);
    mysqli_stmt_close($stmtUpdateStock);

    mysqli_commit($conn);

    //para sa redirection url to receipt
    $encoded_cart = urlencode(json_encode($cart)); 

    $response = [
        'success' => true,
        'transaction_id' => $transaction_id,
        'transaction_number' => $transaction_number,
        'amount_due' => $amount_due,
        'payment_amount' => $payment_amount,
        'change_amount' => $change_amount,
        'pdf_url' => "sales-receipt.php?transaction_id=$transaction_id&transaction_number=$transaction_number&amount_due=$amount_due&payment_amount=$payment_amount&change_amount=$change_amount&cart=$encoded_cart"
    ];

    echo json_encode($response);
    exit;

} catch (Exception $e) {
    mysqli_rollback($conn);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

mysqli_close($conn);
?>
