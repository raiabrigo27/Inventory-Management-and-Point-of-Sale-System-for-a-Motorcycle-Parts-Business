<?php
include "db_connection.php";
session_start();

//Check if the user is logged in, if
//not then redirect them to the login page
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Option</title>
    <link rel="stylesheet" href="/css/option.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="main-container">
        <div class="option-part text-center">
            <h3 class="mb-4" style="color: #ddd;">WHICH ONE TO OPEN?</h3>
            <form action="" method="post">
                <div class="d-flex justify-content-center mb-3">
                    <!-- POS Option -->
                    <div class="option-container" >
                        <a href="sales-interface.php" style="text-decoration: none;">
                        <label class="option-box d-flex align-items-center justify-content-center" onclick="showLoadingModal('pos')">
                        <input type="radio" name="option" value="pos" class="d-none" required>
                        <span><img src="/images/posicon.png" alt=""></span>
                        </label>
                        <div class="option-title">POS</div>
                        </a>
                    </div>
                    
                    <!-- Inventory Option -->
                    <div class="option-container">
                        <a href="inventory-interface.php" style="text-decoration: none;">
                        <label class="option-box d-flex align-items-center justify-content-center" onclick="showLoadingModal('inventory')">
                        <input type="radio" name="option" value="inventory" class="d-none" required>
                        <span><img src="/images/inventoryicon.png" alt=""></span>
                        </label>
                        <div class="option-title">Inventory</div>
                        </a>
                    </div>
                </div>
            </form>

            <div class="modal fade" id="loadingModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content loading-modal-content">
                        <div class="loading-overlay text-center text-white p-4">
                            <h2 class="m-0 text-center">
                                <span style="color: black; text-shadow: -1px -1px 0 white, 1px -1px 0 white, -1px 1px 0 white, 1px 1px 0 white;">M</span><span style="color: red; text-shadow: -1px -1px 0 white, 1px -1px 0 white, -1px 1px 0 white, 1px 1px 0 white;">D</span>
                                MOTORCYCLE AND AUTOMOTIVE WIRING SERVICES
                              </h2>
                              <br> <br>
                            <h5 id="modalSubtitle" class="mb-3">LOADING...</h5>
                            <div class="spinner-border text-light" role="status"></div>
                        </div>
                    </div>
                </div>
            </div>                      
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/js/option-loader.js"></script>
</body>
</html>