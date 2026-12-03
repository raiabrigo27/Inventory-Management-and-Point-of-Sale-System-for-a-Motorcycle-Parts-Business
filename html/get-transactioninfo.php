<?php
include 'db_connection.php';

header('Content-Type: application/json');

$response = [];

$response['date'] = date('Y-m-d H:i:s');

$tables = ['transactions', 'sales'];
foreach ($tables as $table) {
    //query para kunin yung next id sa transaction at sales
    $stmt = $conn->prepare("
        SELECT AUTO_INCREMENT 
        FROM INFORMATION_SCHEMA.TABLES 
        WHERE TABLE_SCHEMA = DATABASE() 
        AND TABLE_NAME = ?
    ");

    if ($stmt === false) {
        $response['error'] = 'Error preparing statement for ' . $table;
        echo json_encode($response);
        exit;
    }

    $stmt->bind_param("s", $table);
    $stmt->execute();

    $stmt->bind_result($autoIncrement);
    if (!$stmt->fetch()) {
        $response[$table . '_next_id'] = 'N/A';
    } else {
        $response[$table . '_next_id'] = $autoIncrement;
    }

    $stmt->close();
}

echo json_encode($response);
?>
