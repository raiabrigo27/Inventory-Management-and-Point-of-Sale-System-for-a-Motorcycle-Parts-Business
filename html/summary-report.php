<?php
require_once('fpdf186/fpdf.php');
include 'db_connection.php';

$pdf = new FPDF();
$pdf->AddPage();

$pdf->Image('../images/logo.png', 10, 10, 30);
$pdf->SetFont('Arial', 'B', 14);
$pdf->SetXY(40, 10);
$pdf->Cell(0, 10, 'MD MOTORCYCLE AND AUTOMOTIVE WIRING SERVICES', 0, 1, 'L');

$pdf->Ln(20);

$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'Inventory Summary Report', 0, 1, 'C');


$pdf->Ln(10);

$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 10, 'Report Date: ' . date('Y-m-d'), 0, 1, 'L');
$pdf->Ln(10);

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'Items Sold Summary (Last 30 Days, by Date)', 0, 1, 'L');

$sql = "
    SELECT
        DATE(t.transaction_date) AS date,
        SUM(s.quantity) AS total_items_sold
    FROM sales s
    JOIN transactions t ON s.transaction_id = t.transaction_id
    WHERE t.transaction_date >= CURDATE() - INTERVAL 30 DAY
    GROUP BY DATE(t.transaction_date)
    ORDER BY date ASC
";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(50, 10, 'Date', 1, 0, 'C');
    $pdf->Cell(30, 10, 'Items Sold', 1, 1, 'C');

    $pdf->SetFont('Arial', '', 10);
    while ($row = $result->fetch_assoc()) {
        $pdf->Cell(50, 10, $row['date'], 1, 0, 'C');
        $pdf->Cell(30, 10, $row['total_items_sold'], 1, 1, 'C');
    }
} else {
    $pdf->Cell(0, 10, 'No data available', 0, 1, 'L');
}
$pdf->Ln(10);

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'Transactions Summary (Last 30 Days)', 0, 1, 'L');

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
if ($result->num_rows > 0) {
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(50, 10, 'Date', 1, 0, 'C');
    $pdf->Cell(30, 10, 'Transactions', 1, 1, 'C');

    $pdf->SetFont('Arial', '', 10);
    while ($row = $result->fetch_assoc()) {
        $pdf->Cell(50, 10, $row['date'], 1, 0, 'C');
        $pdf->Cell(30, 10, $row['total_transactions'], 1, 1, 'C');
    }
} else {
    $pdf->Cell(0, 10, 'No data available', 0, 1, 'L');
}
$pdf->Ln(10);

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'Top Sold Products (Last 30 Days)', 0, 1, 'L');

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
if ($result->num_rows > 0) {
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(90, 10, 'Product Name', 1, 0, 'C');
    $pdf->Cell(30, 10, 'Quantity Sold', 1, 0, 'C');
    $pdf->Cell(30, 10, 'Total Sales', 1, 1, 'C');

    $pdf->SetFont('Arial', '', 10);
    while ($row = $result->fetch_assoc()) {
        $pdf->Cell(90, 10, htmlspecialchars($row['prod_name']), 1, 0, 'L');
        $pdf->Cell(30, 10, $row['total_quantity_sold'], 1, 0, 'C');
        $pdf->Cell(30, 10, 'Php ' . number_format($row['total_sales'], 2), 1, 1, 'C');
    }
} else {
    $pdf->Cell(0, 10, 'No data available', 0, 1, 'L');
}
$pdf->Ln(10);

//inventory page
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'Inventory List', 0, 1, 'L');
$pdf->Ln(5);

$sql = "
    SELECT 
        prod_id, 
        prod_name, 
        prod_price, 
        prod_qty, 
        prod_brand, 
        prod_status, 
        prod_category
    FROM inventory
";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    $pdf->SetFont('Arial', 'B', 8);
    $pdf->Cell(15, 7, 'ID', 1, 0, 'C');
    $pdf->Cell(45, 7, 'Name', 1, 0, 'C');
    $pdf->Cell(20, 7, 'Price', 1, 0, 'C');
    $pdf->Cell(15, 7, 'Qty', 1, 0, 'C');
    $pdf->Cell(25, 7, 'Brand', 1, 0, 'C');
    $pdf->Cell(25, 7, 'Status', 1, 0, 'C');
    $pdf->Cell(35, 7, 'Category', 1, 1, 'C');

    $pdf->SetFont('Arial', '', 8);
    while ($row = $result->fetch_assoc()) {
        $pdf->Cell(15, 6, $row['prod_id'], 1);
        $pdf->Cell(45, 6, htmlspecialchars($row['prod_name']), 1);
        $pdf->Cell(20, 6, 'Php ' . number_format($row['prod_price'], 2), 1, 0, 'R');
        $pdf->Cell(15, 6, $row['prod_qty'], 1, 0, 'C');
        $pdf->Cell(25, 6, htmlspecialchars($row['prod_brand']), 1);
        $pdf->Cell(25, 6, htmlspecialchars($row['prod_status']), 1);
        $pdf->Cell(35, 6, htmlspecialchars($row['prod_category']), 1, 1);
    }
} else {
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(0, 10, 'No inventory data available.', 0, 1, 'L');
}


$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'Bundles List', 0, 1, 'L');
$pdf->Ln(5);

//prinst bundle contents
$bundle_sql = "SELECT bundle_id, bundle_name, bundle_discount FROM bundles";
$bundle_result = $conn->query($bundle_sql);

if ($bundle_result->num_rows > 0) {
    while ($bundle = $bundle_result->fetch_assoc()) {
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(0, 8, "Bundle: " . $bundle['bundle_name'], 0, 1);
        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(0, 6, "Discount: " . $bundle['bundle_discount'] . "%", 0, 1);
        
        $items_sql = "
            SELECT p.prod_name
            FROM bundle_items b
            JOIN inventory p ON b.prod_id = p.prod_id
            WHERE b.bundle_id = " . intval($bundle['bundle_id']) . "
        ";
        $items_result = $conn->query($items_sql);

        if ($items_result->num_rows > 0) {
            $pdf->SetFont('Arial', 'I', 9);
            $pdf->Cell(5);
            $pdf->Cell(0, 6, 'Included Products:', 0, 1);
            $pdf->SetFont('Arial', '', 9);
            while ($item = $items_result->fetch_assoc()) {
                $pdf->Cell(10);
                $pdf->Cell(0, 6, '- ' . htmlspecialchars($item['prod_name']), 0, 1);
            }
        } else {
            $pdf->Cell(10);
            $pdf->Cell(0, 6, 'No products in this bundle.', 0, 1);
        }

        $pdf->Ln(5);
    }
} else {
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(0, 10, 'No bundles available.', 0, 1, 'L');
}


header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="inventory_summary_report.pdf"');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');
$pdf->Output('D', 'inventory_summary_report.pdf');
exit();
?>
