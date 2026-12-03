<?php
include 'db_connection.php';

$fromDate = $_GET['fromDate'] ?? '';
$toDate = $_GET['toDate'] ?? '';
$transactionCode = $_GET['transactionCode'] ?? '';

$sql = 'SELECT transactions.transaction_date, transactions.transaction_number, 
               SUM(sales.quantity) AS items, 
               transactions.total_amount, 
               transactions.payment_method 
        FROM transactions 
        INNER JOIN sales ON transactions.transaction_id = sales.transaction_id';

$conditions = [];
$params = [];

//date selector input
if (!empty($fromDate) && !empty($toDate)) {
    $conditions[] = 'transactions.transaction_date BETWEEN ? AND ?';
    $params[] = $fromDate . " 00:00:00";
    $params[] = $toDate . " 23:59:59";
}

//transaction code input
if (!empty($transactionCode)) {
    $conditions[] = 'transactions.transaction_number LIKE ?';
    $params[] = '%' . $transactionCode . '%';
}

//both date and transaction code
if (!empty($conditions)) {
    $sql .= ' WHERE ' . implode(' AND ', $conditions);
}

//grouping
$sql .= ' GROUP BY transactions.transaction_id';

$stmt = $conn->prepare($sql);

//dynamic parameter binding
if (count($params) === 3) {
    $stmt->bind_param("sss", $params[0], $params[1], $params[2]);
} elseif (count($params) === 2) {
    $stmt->bind_param("ss", $params[0], $params[1]);
} elseif (count($params) === 1) {
    $stmt->bind_param("s", $params[0]);
}

$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo    "<td>" . $row['transaction_date'] . "</td>";
        echo    "<td>" . $row['transaction_number'] . "</td>";
        echo    "<td>" . $row['items'] . "</td>";
        echo    "<td>" . $row['total_amount'] . "</td>";
        echo    "<td>" . $row['payment_method'] . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='5'>No results found.</td></tr>";
}
?>
