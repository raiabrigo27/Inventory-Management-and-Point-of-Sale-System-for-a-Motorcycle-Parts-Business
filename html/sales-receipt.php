<?php
require_once('fpdf186/fpdf.php');
//dagdagan nalang ng format o design pag need pa
if (isset($_GET['cart'])) {
    $cart = json_decode(urldecode($_GET['cart']), true);

    $total_price = 0;

    $pdf = new FPDF();
    $pdf->AddPage();
    
    $pdf->SetFont('Arial', 'B', 16);

    //logo at title
    $pdf->Image('../images/logo.png', 10, 10, 30);
    $pdf->SetFont('Arial', 'B', 14); 
    $pdf->SetXY(40, 10);
    $pdf->Cell(0, 10, 'MD MOTORCYCLE AND AUTOMOTIVE WIRING SERVICES', 0, 1, 'L');

    
    $pdf->Ln(30); 
    $pdf->Cell(0, 10, 'Sales Receipt', 0, 1, 'C'); 

    $pdf->SetFont('Arial', 'B', 12);

    $pdf->Cell(90, 10, 'Product Name', 1, 0, 'C');
    $pdf->Cell(30, 10, 'Quantity', 1, 0, 'C');
    $pdf->Cell(30, 10, 'Price', 1, 0, 'C');
    $pdf->Cell(30, 10, 'Total', 1, 1, 'C'); 

    $pdf->SetFont('Arial', '', 12);

    foreach ($cart as $item) {
        $prod_qty = $item['quantity'] ?? 1;
        $prod_price = $item['price'];
        $prod_discount = $item['discount'] ?? 0;

        $item_total = $prod_qty * $prod_price;
        $total_price += $item_total;

        $pdf->Cell(90, 10, htmlspecialchars($item['name']), 1, 0, 'L');
        $pdf->Cell(30, 10, $prod_qty, 1, 0, 'C');
        $pdf->Cell(30, 10, 'Php ' . number_format($prod_price, 2), 1, 0, 'C');
        $pdf->Cell(30, 10, 'Php ' . number_format($item_total, 2), 1, 1, 'C');
    }

    $pdf->Ln(5);

    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(0, 10, 'Total Amount: Php ' . number_format($total_price, 2), 0, 1, 'R');

    if (isset($_GET['transaction_number'])) {
        $pdf->Ln(5);
        $pdf->SetFont('Arial', '', 12);
        $pdf->Cell(0, 10, 'Transaction Number: ' . htmlspecialchars($_GET['transaction_number']), 0, 1);
    }

    if (isset($_GET['payment_amount'])) {
        $pdf->Cell(0, 10, 'Payment Amount: Php ' . number_format($_GET['payment_amount'], 2), 0, 1);
    }

    if (isset($_GET['change_amount'])) {
        $pdf->Cell(0, 10, 'Change Amount: Php ' . number_format($_GET['change_amount'], 2), 0, 1);
    }

    $pdf->Output('D', 'sales_receipt_' . $_GET['transaction_number'] . '.pdf');
} else {
    echo "No cart data received.";
}
?>
