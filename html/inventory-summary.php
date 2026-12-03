<?php
include 'db_connection.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

if ($action === 'top_sold') {
    //query for products sold most within the month
    $sql = "
        SELECT 
            p.prod_name, 
            SUM(s.quantity) AS total_quantity_sold,
            SUM(s.subtotal) AS total_sales
        FROM sales s
        JOIN inventory p ON s.prod_id = p.prod_id
        JOIN transactions t ON s.transaction_id = t.transaction_id
        WHERE t.transaction_date >= CURDATE() - INTERVAL 30 DAY
        GROUP BY s.prod_id
        ORDER BY total_quantity_sold DESC
        LIMIT 5
    ";

    $result = $conn->query($sql);
    
    if (!$result) {
        echo json_encode(['error' => 'SQL Error', 'details' => $conn->error]);
        exit;
    }

    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    echo json_encode($data);
    exit;

} elseif ($action === 'transaction_counts') {
    //query for # of transactions made
    $sql = "
        SELECT 
            SUM(CASE WHEN DATE(transaction_date) = CURDATE() THEN 1 ELSE 0 END) AS today,
            SUM(CASE WHEN transaction_date >= CURDATE() - INTERVAL 7 DAY THEN 1 ELSE 0 END) AS this_week,
            SUM(CASE WHEN transaction_date >= CURDATE() - INTERVAL 30 DAY THEN 1 ELSE 0 END) AS this_month
        FROM transactions
    ";

    $result = $conn->query($sql);

    if (!$result) {
        echo json_encode(['error' => 'SQL Error', 'details' => $conn->error]);
        exit;
    }

    $data = $result->fetch_assoc();

    echo json_encode($data);
    exit;

} elseif ($action === 'transactions_bar_chart') {
    //transactions of last 30 days
    $sql = "
        SELECT 
            DATE(transaction_date) AS date,
            COUNT(*) AS total_transactions
        FROM transactions
        WHERE transaction_date >= CURDATE() - INTERVAL 30 DAY
        GROUP BY DATE(transaction_date)
        ORDER BY date ASC
    ";

    $result = $conn->query($sql);
    $data = [];

    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    echo json_encode($data);
    exit;
} elseif ($action === 'items_sold_bar_chart') {
    //items sold last 30 days
    $sql = "
        SELECT 
            DATE(t.transaction_date) AS date,
            SUM(s.quantity) AS total_sold
        FROM sales s
        JOIN transactions t ON s.transaction_id = t.transaction_id
        WHERE t.transaction_date >= CURDATE() - INTERVAL 30 DAY
        GROUP BY DATE(t.transaction_date)
        ORDER BY date ASC
    ";

    $result = $conn->query($sql);
    $data = [];

    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    echo json_encode($data);
    exit;

} elseif ($action === 'items_sold_summary') {
    $sql = "
        SELECT 
            SUM(CASE WHEN DATE(t.transaction_date) = CURDATE() THEN s.quantity ELSE 0 END) AS today_sold,
            SUM(CASE WHEN t.transaction_date >= CURDATE() - INTERVAL 7 DAY THEN s.quantity ELSE 0 END) AS last_7_days_sold,
            SUM(CASE WHEN t.transaction_date >= CURDATE() - INTERVAL 30 DAY THEN s.quantity ELSE 0 END) AS last_30_days_sold
        FROM sales s
        JOIN transactions t ON s.transaction_id = t.transaction_id
    ";

    $result = $conn->query($sql);

    if (!$result) {
        echo json_encode(['error' => 'SQL Error', 'details' => $conn->error]);
        exit;
    }

    $data = $result->fetch_assoc();
    echo json_encode($data);
    exit;
} else {
    echo json_encode(['error' => 'Invalid action.']);
    exit;
}
