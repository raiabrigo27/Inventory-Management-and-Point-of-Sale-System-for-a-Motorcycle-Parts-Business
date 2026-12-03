<?php
require_once('fpdf186/fpdf.php');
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

if (!empty($fromDate) && !empty($toDate)) {
    $conditions[] = 'transactions.transaction_date BETWEEN ? AND ?';
    $params[] = $fromDate . " 00:00:00";
    $params[] = $toDate . " 23:59:59";
}

if (!empty($transactionCode)) {
    $conditions[] = 'transactions.transaction_number LIKE ?';
    $params[] = '%' . $transactionCode . '%';
}

if (!empty($conditions)) {
    $sql .= ' WHERE ' . implode(' AND ', $conditions);
}

$sql .= ' GROUP BY transactions.transaction_id';

$stmt = $conn->prepare($sql);

if (count($params) === 3) {
    $stmt->bind_param("sss", $params[0], $params[1], $params[2]);
} elseif (count($params) === 2) {
    $stmt->bind_param("ss", $params[0], $params[1]);
} elseif (count($params) === 1) {
    $stmt->bind_param("s", $params[0]);
}

$stmt->execute();
$result = $stmt->get_result();

$pdf = new FPDF();
$pdf->AddPage();

$pdf->SetFont('Arial', 'B', 16);
$pdf->Image('../images/logo.png', 10, 10, 30); // Logo
$pdf->SetFont('Arial', 'B', 14);
$pdf->SetXY(40, 10);
$pdf->Cell(0, 10, 'MD MOTORCYCLE AND AUTOMOTIVE WIRING SERVICES', 0, 1, 'L');
$pdf->Ln(20);
$pdf->Cell(0, 10, 'Sales History Report', 0, 1, 'C');
$pdf->Ln(10);

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(40, 10, 'Transaction Date', 1, 0, 'C');
$pdf->Cell(40, 10, 'Transaction Number', 1, 0, 'C');
$pdf->Cell(30, 10, 'Items Sold', 1, 0, 'C');
$pdf->Cell(40, 10, 'Total Amount', 1, 0, 'C');
$pdf->Cell(40, 10, 'Payment Method', 1, 1, 'C');

$pdf->SetFont('Arial', '', 12);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $pdf->Cell(40, 10, $row['transaction_date'], 1, 0, 'C');
        $pdf->Cell(40, 10, $row['transaction_number'], 1, 0, 'C');
        $pdf->Cell(30, 10, $row['items'], 1, 0, 'C');
        $pdf->Cell(40, 10, 'Php ' . number_format($row['total_amount'], 2), 1, 0, 'C');
        $pdf->Cell(40, 10, $row['payment_method'], 1, 1, 'C');
    }
} else {
    $pdf->Cell(0, 10, 'No results found for the given criteria.', 1, 1, 'C');
}

$pdf->Output('D', 'sales-history-receipt.pdf');
?>
