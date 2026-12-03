<?php
include 'db_connection.php';

$message = "";
$toastClass = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $prod_name = mysqli_real_escape_string($conn, $_POST['prod_name']);
    $prod_price = mysqli_real_escape_string($conn, $_POST['prod_price']);
    $prod_qty = mysqli_real_escape_string($conn, $_POST['prod_qty']);
    $prod_brand = mysqli_real_escape_string($conn, $_POST['prod_brand']);
    $prod_status = mysqli_real_escape_string($conn, $_POST['prod_status']);
    $prod_category = mysqli_real_escape_string($conn, $_POST['prod_category']);

    $target_dir = "../images/";
    $upload_ok = true;
    $prod_img = "";

    if (isset($_FILES["prod_img"]) && $_FILES["prod_img"]["error"] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES["prod_img"]["tmp_name"];
        $file_name = basename($_FILES["prod_img"]["name"]);
        $imageFileType = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        $check = getimagesize($file_tmp);
        if ($check === false) {
            $message = "File is not a valid image.";
            $toastClass = "#dc3545";
            $upload_ok = false;
        }

        $unique_name = uniqid("img_", true) . "." . $imageFileType;
        $target_file = $target_dir . $unique_name;

        if ($upload_ok && move_uploaded_file($file_tmp, $target_file)) {
            $prod_img = "../images/" . $unique_name;
        } else {
            $message = "Error uploading image.";
            $toastClass = "#dc3545";
            $upload_ok = false;
        }
    } else {
        $message = "No image selected or upload error.";
        $toastClass = "#dc3545";
        $upload_ok = false;
    }

    if ($upload_ok) {
        $checkStmt = $conn->prepare("SELECT prod_name FROM inventory WHERE prod_name = ?");
        $checkStmt->bind_param("s", $prod_name);
        $checkStmt->execute();
        $checkStmt->store_result();

        if ($checkStmt->num_rows > 0) {
            $message = "Product name already exists.";
            $toastClass = "#007bff";
        } else {
            $stmt = $conn->prepare("INSERT INTO inventory (prod_img, prod_name, prod_price, prod_qty, prod_brand, prod_status, prod_category) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssdisss", $prod_img, $prod_name, $prod_price, $prod_qty, $prod_brand, $prod_status, $prod_category);

            if ($stmt->execute()) {
                $message = "Product added successfully.";
                $toastClass = "#28a745";

                header("Location: inventory-interface.php");
                exit;
            } else {
                $message = "Error: " . $stmt->error;
                $toastClass = "#dc3545";
            }

            $stmt->close();
        }
        $checkStmt->close();
    }

    $conn->close();
}
?>
