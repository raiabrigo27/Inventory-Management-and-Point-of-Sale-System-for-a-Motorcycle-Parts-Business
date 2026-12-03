<?php
include 'db_connection.php';

$message = "";
$toastClass = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $editId = mysqli_real_escape_string($conn, $_POST['editId']);
    $editImg = mysqli_real_escape_string($conn, $_POST['editImg']);
    $editName = mysqli_real_escape_string($conn, $_POST['editName']);
    $editPrice = mysqli_real_escape_string($conn, $_POST['editPrice']);
    $editQty = mysqli_real_escape_string($conn, $_POST['editQty']);
    $editBrand = mysqli_real_escape_string($conn, $_POST['editBrand']);
    $editStatus = mysqli_real_escape_string($conn, $_POST['editStatus']);
    $editCategory = mysqli_real_escape_string($conn, $_POST['editCategory']);
    $existingImg = mysqli_real_escape_string($conn, $_POST['existingImg']);

    $target_dir = "../images/";
    $newImgPath = $existingImg;

    if (isset($_FILES['editImg']) && $_FILES['editImg']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['editImg']['tmp_name'];
        $file_name = basename($_FILES['editImg']['name']);
        $imageFileType = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        $check = getimagesize($file_tmp);
        if ($check !== false) {
            $unique_name = uniqid("img_", true) . "." . $imageFileType;
            $target_file = $target_dir . $unique_name;

            if (move_uploaded_file($file_tmp, $target_file)) {
                $newImgPath = "../images/" . $unique_name;
            } else {
                $message = "Image upload failed.";
                $toastClass = "#dc3545";
            }
        } else {
            $message = "Invalid image file.";
            $toastClass = "#dc3545";
        }
    }

    $stmt = $conn->prepare("UPDATE inventory SET prod_img = ?, prod_name = ?, prod_price = ?, prod_qty = ?, prod_brand = ?, prod_status = ?, prod_category = ? WHERE prod_id = ?");
    $stmt->bind_param("ssdisssi", $newImgPath, $editName, $editPrice, $editQty, $editBrand, $editStatus, $editCategory, $editId);

    if ($stmt->execute()) {
        $message = "Product modified successfully";
        $toastClass = "#28a745";

        header("Location: inventory-interface.php");
        exit;
    } else {
        $message = "Error: " . $stmt->error;
        $toastClass = "#dc3545";
    }

    $stmt->close();
    $conn->close();
}
?>
