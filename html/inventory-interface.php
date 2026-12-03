<?php
include "db_connection.php";
session_start();

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$notif_count = 0;
$lowStockCount = 0;
$outOfStockCount = 0;

$sql = "SELECT i.prod_name, pn.prod_status 
        FROM product_notifications pn
        JOIN inventory i ON pn.prod_id = i.prod_id
        WHERE pn.prod_notif = 1";

$notifications = [];
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $notif_count = $result->num_rows;
    while ($row = $result->fetch_assoc()) {
        $notifications[] = $row;
    }
}

function getStatusClass($status) {
    return match($status) {
        'LowStock' => 'text-warning',
        'OutOfStock' => 'text-danger',
        'Available' => 'text-success',
        default => 'text-secondary'
    };
}
        

$sql1 = "
    SELECT 
        SUM(CASE WHEN i.prod_qty = 0 THEN 1 ELSE 0 END) AS out_of_stock,
        SUM(CASE WHEN i.prod_qty > 0 AND i.prod_qty <= n.prod_threshold THEN 1 ELSE 0 END) AS low_stock
    FROM inventory i
    JOIN product_notifications n ON i.prod_id = n.prod_id
    WHERE n.prod_notif = 1
";

$result = $conn->query($sql1);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $lowStockCount = (int) $row['low_stock'];
    $outOfStockCount = (int) $row['out_of_stock'];
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INVENTORY</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="/css/inventory.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- HEADER -->
    <div class="container-fluid title-part d-flex px-4">
        <div class="d-flex align-items-center w-100 justify-content-center">
            <img src="/images/logo.png" alt="Left Logo" class="title-logo">
            
            <h1 class="m-0 text-center">
                <span style="color: black; text-shadow: -1px -1px 0 white, 1px -1px 0 white, -1px 1px 0 white, 1px 1px 0 white;">M</span><span style="color: red; text-shadow: -1px -1px 0 white, 1px -1px 0 white, -1px 1px 0 white, 1px 1px 0 white;">D</span>
                <span style="font-weight: normal; color: white;"> MOTORCYCLE AND AUTOMOTIVE WIRING SERVICES</span>
            </h1>
            
            <img src="/images/logo.png" alt="Right Logo" class="title-logo">
        </div>
    </div>



    <div class="dashboard-layout">
        <div class="sidebar">
            <div class="sidebar-tabs">
                <div class="tab active">INVENTORY</div>
                <div class="tab">BUNDLES</div>
                <div class="tab">SUMMARY</div>              
            </div>
            <div class="tab-buttons">
                <button onclick="showLoadingModal('pos')">GO TO POS</button>
                <a href="logout.php"><button>LOG OUT</button></a>
            </div>
        </div>

        <div class="middle-column p-2">
            <div class="d-flex justify-content-end align-items-center m-1" style="width: 98%; position: relative; z-index: 10;">
                <!--notif bell w/ dropdown-->
                <div class="dropdown">
                    <button class="btn btn-light position-relative" id="notifDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-bell" style="font-size: 1rem;"></i>
                        <?php if ($notif_count > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                <?= $notif_count ?>
                                <span class="visually-hidden">Unread messages</span>
                            </span>
                        <?php endif; ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end p-2" aria-labelledby="notifDropdown" style="min-width: 500px;">
                        <?php if ($notif_count > 0): ?>
                            <?php foreach ($notifications as $row): ?>
                                <li>
                                    <a class="dropdown-item text-wrap" href="#">
                                        <strong><?= htmlspecialchars($row['prod_name']) ?></strong> - <?= htmlspecialchars($row['prod_status']) ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li><span class="dropdown-item text-muted">No new notifications</span></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>



            <div class="main-content">
                <div id="inventory-tab">
                    <div class="card">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h3 class="mb-0">Inventory <span style="color:red">Table</span></h3>
                            <input type="text" id="search-input" class="form-control w-25" placeholder="Search by ID, Name, Brand, Category">
                        </div>
                        <table class="data-table">
                        <?php
                        //sorting parameters
                        $sort = isset($_GET['sort']) ? $_GET['sort'] : 'prod_id';
                        $order = isset($_GET['order']) ? $_GET['order'] : 'asc';
                        $toggleOrder = $order === 'asc' ? 'desc' : 'asc';
                        //baguhin na lang dito kung ilan per page ang ipapakita na product
                        $perPage = 5;
                        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                        $startAt = $perPage * ($page - 1);

                        //up down indicator
                        function sortArrow($column, $currentSort, $currentOrder) {
                            if ($column === $currentSort) {
                                return $currentOrder === 'asc' ? ' ▲' : ' ▼';
                            }
                            return '';
                        }
                        ?>

                        <thead>
                            <tr>
                                <th><a href="?page=<?= $page ?>&sort=prod_id&order=<?= $toggleOrder ?>">No<?= sortArrow('prod_id', $sort, $order) ?></a></th>
                                <th>Image</th>
                                <th><a href="?page=<?= $page ?>&sort=prod_name&order=<?= $toggleOrder ?>">Product Name<?= sortArrow('prod_name', $sort, $order) ?></a></th>
                                <th><a href="?page=<?= $page ?>&sort=prod_price&order=<?= $toggleOrder ?>">Price<?= sortArrow('prod_price', $sort, $order) ?></a></th>
                                <th><a href="?page=<?= $page ?>&sort=prod_qty&order=<?= $toggleOrder ?>">Quantity<?= sortArrow('prod_qty', $sort, $order) ?></a></th>
                                <th><a href="?page=<?= $page ?>&sort=prod_brand&order=<?= $toggleOrder ?>">Brand<?= sortArrow('prod_brand', $sort, $order) ?></a></th>
                                <th><a href="?page=<?= $page ?>&sort=prod_status&order=<?= $toggleOrder ?>">Status<?= sortArrow('prod_status', $sort, $order) ?></a></th>
                                <th><a href="?page=<?= $page ?>&sort=prod_category&order=<?= $toggleOrder ?>">Category<?= sortArrow('prod_category', $sort, $order) ?></a></th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                            <tbody>
                            <?php
                                $notifications = [];

                                $countSql = "SELECT COUNT(*) as total FROM inventory";
                                $countResult = $conn->query($countSql);
                                $countRow = $countResult->fetch_assoc();
                                $totalPages = ceil($countRow['total'] / $perPage);

                                //sort inputs
                                $allowedSorts = ['prod_id', 'prod_name', 'prod_price', 'prod_qty', 'prod_brand', 'prod_status', 'prod_category'];
                                $allowedOrders = ['asc', 'desc'];

                                if (!in_array($sort, $allowedSorts)) $sort = 'prod_id';
                                if (!in_array($order, $allowedOrders)) $order = 'asc';

                                $sql = "SELECT * FROM inventory ORDER BY $sort $order LIMIT $startAt, $perPage";

                                $result = $conn->query($sql);

                                if ($result && $result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        if ($row['prod_qty'] == 0) {
                                            $notifications[] = [
                                                'message' => "{$row['prod_name']} is OUT OF STOCK!",
                                                'type' => 'danger'
                                            ];
                                        } elseif ($row['prod_qty'] < 10) {
                                            $notifications[] = [
                                                'message' => "{$row['prod_name']} is running LOW on stock ({$row['prod_qty']} left).",
                                                'type' => 'warning'
                                            ];
                                        }

                                        echo "<tr>";
                                        echo    "<td>" . $row['prod_id'] . "</td>";
                                        echo    "<td><img src='" . $row['prod_img'] . "' alt='Product Image' width='50'></td>";
                                        echo    "<td>" . $row['prod_name'] . "</td>";
                                        echo    "<td>" . $row['prod_price'] . "</td>";
                                        echo    "<td>" . $row['prod_qty'] . "</td>";
                                        echo    "<td>" . $row['prod_brand'] . "</td>";
                                        echo    "<td>" . $row['prod_status'] . "</td>";
                                        echo    "<td>" . $row['prod_category'] . "</td>";
                                        echo "<td>
                                                <button class='edit-btn btn btn-sm btn-outline-primary'>Edit</button>
                                                <button class='delete-btn btn btn-sm btn-outline-danger' data-id='" . $row['prod_id'] . "'>Delete</button>
                                            </td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='9'>No results found.</td></tr>";
                                }


                                echo "<div class='pagination' style='margin-top: 20px;'>";
                                for ($i = 1; $i <= $totalPages; $i++) {
                                    if ($i == $page) {
                                        echo "<span style='margin:0 5px; font-weight: bold;'>$i</span>";
                                    } else {
                                        echo "<a href='inventory-interface.php?page=$i&sort=$sort&order=$order' style='margin:0 5px;'>$i</a>";
                                    }
                                }
                                echo "</div>";            

                                ?>
                            </tbody>
                        </table>
                        <button class="btn btn-secondary btn-sm w-auto mx-auto d-block add-product-btn" style="width: 200px; color: black;">Add Product</button>
                    </div>
                </div>
                <!--bundle sa js yung content para scalable -->
                <div id="bundles-tab" style="display: none;">
                    <div class="bundles-grid" id="bundleGrid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px; padding: 5px 20px;">
                    </div>
                    <div class="text-center mt-3">
                        <button class="btn btn-primary" onclick="openAddBundleModal()">Add New Bundle</button>
                    </div>
                </div>

                <div id="summary-tab" style="display: none;">
                    <div class="analytics-grid">
                        <div class="card">
                            <h3>Items <span style="color:red">Sold</span> (Last 30 Days)</h3>
                            <div class="chart-container">
                                <canvas id="itemsSoldBarChart"></canvas>
                            </div>
                        </div>
                        <div class="card">
                            <h3>Completed <span style="color:red">Transactions</span> (Last 30 Days)</h3>
                            <div class="chart-container">
                                <canvas id="transactionsBarChart"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <h3>Top <span style="color:red">5 Sold Products</span> (Last 30 Days)</h3>
                        <div class="table-container">
                            <table class="data-table" id="topSoldTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Product Name</th>
                                        <th>Quantity Sold</th>
                                        <th>Total Sales</th>
                                    </tr>
                                </thead>
                                <tbody>                                   
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="d-flex justify-content-center">
                        <button id="printReportButton" class="btn btn-primary">Print Inventory Summary Report</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="report-section" style="font-weight: normal;">
            <div class="report-card">
                <div class="report-metrics">
                    <h4>Transaction Summary</h4>
                    <div class="metrics-container">
                        <div class="metric-box">
                        <div class="metric-value" id="transactionsToday">0</div>
                        <div class="metric-label">Today</div>
                        </div>
                        <div class="metric-box">
                        <div class="metric-value" id="transactionsWeek">0</div>
                        <div class="metric-label">This Week</div>
                        </div>
                        <div class="metric-box">
                        <div class="metric-value" id="transactionsMonth">0</div>
                        <div class="metric-label">This Month</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="report-card">
                <h4>Recent Alerts</h4>
                <ul class="alert-list" id="alertList">
                    <?php
                    if (!empty($notifications)) {
                        foreach ($notifications as $notif) {
                            $color = $notif['type'] === 'danger' ? 'red' : 'orange';
                            echo "<li style='color: $color;'>{$notif['message']}</li>";
                        }
                    } else {
                        echo "<li style='color: green;'>No alerts. All stocks are good!</li>";
                    }
                    ?>
                </ul>
                <canvas id="stockChart" style="display: none; max-height: 250px;"></canvas>
            </div>
            <div class="report-card">
                <div class="report-metrics">
                    <h4>Items Sold Summary</h4>
                    <div class="metrics-container">
                        <div class="metric-box">
                        <div class="metric-value" id="soldToday">0</div>
                        <div class="metric-label">Today</div>
                        </div>
                        <div class="metric-box">
                        <div class="metric-value" id="soldWeek">0</div>
                        <div class="metric-label">This Week</div>
                        </div>
                        <div class="metric-box">
                        <div class="metric-value" id="soldMonth">0</div>
                        <div class="metric-label">This Month</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Product Modal -->
    <div id="addProductModal" class="modal fade" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg" style="min-width: 500px;">
            <div class="modal-content p-3">
                <div class="modal-header">
                    <h5 class="modal-title">Input New Product Information</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <form action="add-product.php" method="post" class="form-control" id="addProductForm" enctype="multipart/form-data" onsubmit="return confirmSubmit();">
                        <input type="hidden" name="prod_id" id="prod_id">
                        <div class="mb-3">
                            <label for="prod_img">Product Image</label>
                            <input type="file" class="form-control" name="prod_img" id="prod_img" accept="image/*" required>
                        </div>
                        <div class="mb-3">
                            <label>Image Preview:</label>
                            <img id="imagePreview" src="" alt="Preview" style="max-width: 100%; display: none;">
                        </div>
                        <div class="mb-3">
                            <label for="prod_name">Name</label>
                            <input type="text" class="form-control" name="prod_name" id="prod_name" placeholder="Product Name" required>
                        </div>
                        <div class="mb-3">
                            <label for="prod_price">Price</label>
                            <input type="number" class="form-control" name="prod_price" id="prod_price" placeholder="Product Price" required step=".01">
                        </div> 
                        <div class="mb-3">
                            <label for="prod_qty">Quantity</label>
                            <input type="number" class="form-control" name="prod_qty" id="prod_qty" placeholder="Quantity" required>
                        </div>           
                        <div class="mb-3">
                            <label for="prod_brand">Brand</label>
                            <input type="text" class="form-control" name="prod_brand" id="prod_brand" placeholder="Product Brand" required>
                        </div>
                        <div class="mb-3">
                            <label for="prod_status">Status</label>
                            <input type="text" class="form-control" name="prod_status" id="prod_status" placeholder="Product Status" required>
                        </div>
                        <div class="mb-3">
                            <label for="prod_category">Category</label>
                            <input type="text" class="form-control" name="prod_category" id="prod_category" placeholder="Product Category" required>
                        </div>
                    </form>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success" form="addProductForm">Add Product</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Product Modal -->
    <div id="editProductModal" class="modal fade" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg" style="min-width: 500px;">
            <div class="modal-content p-3">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <form id="editProductForm" method="POST" action="edit-product.php" enctype="multipart/form-data">
                        <input type="hidden" name="editId" id="editId">
                        <input type="hidden" name="existingImg" id="existingImg">

                        <div class="mb-3">
                            <label for="editImg">Product Image</label>
                            <input type="file" class="form-control" name="editImg" id="editImg">
                        </div>
                        <div class="mb-3">
                            <label for="editImgPreview">Current Image</label>
                            <img id="editImgPreview" src="" alt="Image Preview" class="img-fluid" style="max-width: 100%; display: none;">
                        </div>
                        <div class="mb-3">
                            <label for="editName">Name</label>
                            <input type="text" class="form-control" name="editName" id="editName" required>
                        </div>
                        <div class="mb-3">
                            <label for="editPrice">Price</label>
                            <input type="number" class="form-control" name="editPrice" id="editPrice" required step=".01">
                        </div>   
                        <div class="mb-3">
                            <label for="editQty">Quantity</label>
                            <input type="number" class="form-control" name="editQty" id="editQty" required>
                        </div>           
                        <div class="mb-3">
                            <label for="editBrand">Brand</label>
                            <input type="text" class="form-control" name="editBrand" id="editBrand" required>
                        </div>
                        <div class="mb-3">
                            <label for="editStatus">Status</label>
                            <input type="text" class="form-control" name="editStatus" id="editStatus" required>
                        </div>
                        <div class="mb-3">
                            <label for="editCategory">Category</label>
                            <input type="text" class="form-control" name="editCategory" id="editCategory" required>
                        </div>
                    </form>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success" form="editProductForm">Save Changes</button>
                </div>
            </div>
        </div>
    </div>


    <!--Add Bundle Modal-->
    <div class="modal fade" id="bundleModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg" style="min-width: 500px;">
            <div class="modal-content p-3">
            <div class="modal-header">
                <h5 class="modal-title">Bundle Options</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form id="bundleForm">
                <input type="hidden" id="bundle_id">

                <div class="mb-3">
                    <label>Bundle Name</label>
                    <input type="text" class="form-control" id="bundle_name" required>
                </div>

                <div class="mb-3">
                    <label>Discount (%)</label>
                    <input type="number" class="form-control" id="bundle_discount" required>
                </div>

                <div class="mb-3">
                    <label>Assign Products</label>
                    <select multiple class="form-control" id="bundle_products">
                    </select>
                </div>
                </form>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-success" onclick="saveBundle()">Save Bundle</button>
            </div>
            </div>
        </div>
    </div>


    <!-- POS Loading Modal -->
    <div class="modal fade" id="loadingModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content loading-modal-content">
                <div class="loading-overlay text-center text-white p-4">
                    <h2 class="m-0 text-center">
                        <span style="color: black; text-shadow: -1px -1px 0 white, 1px -1px 0 white, -1px 1px 0 white, 1px 1px 0 white;">M</span>
                        <span style="color: red; text-shadow: -1px -1px 0 white, 1px -1px 0 white, -1px 1px 0 white, 1px 1px 0 white;">D</span>
                        <span style="color: white;">MOTORCYCLE AND AUTOMOTIVE WIRING SERVICES</span>
                        </h2>                          
                        <br> <br>
                    <h5 id="modalSubtitle" class="mb-3">LOADING...</h5>
                    <div class="spinner-border text-light" role="status"></div>
                </div>
            </div>
        </div>
    </div>                      
         
  
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        //ajax ng search
        $(document).ready(function () {
            $('#search-input').on('keyup', function () {
                let query = $(this).val();

                if (query.trim() === "") {
                    window.location.href = 'inventory-interface.php';
                    reloadInventoryTable();
                } else {
                    $.ajax({
                        url: 'search-inventory.php',
                        method: 'GET',
                        data: { q: query },
                        success: function (response) {
                            $('.data-table tbody').html(response);
                        }
                    });
                }
            });
            //reload pag walang laman search
            function reloadInventoryTable() {
                $.ajax({
                    url: 'search-inventory.php',
                    method: 'GET',
                    data: { q: '' },
                    success: function (response) {
                        $('.data-table tbody').html(response);
                    }
                });
            }
        });
    </script>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        //sa notif stock
        const stockCounts = {
            lowStock: <?php echo $lowStockCount ?? 0; ?>,
            outOfStock: <?php echo $outOfStockCount ?? 0; ?>
        };
    </script>
    <script>
        //ito sa print summary
        document.getElementById('printReportButton').addEventListener('click', function() {
            window.open('/html/summary-report.php', '_blank');
        });
    </script>
    <script src="/js/inventory.js"></script>
    <script src="/js/inventory-summary.js"></script>
    <script src="/js/option-loader.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</body>
</html>
