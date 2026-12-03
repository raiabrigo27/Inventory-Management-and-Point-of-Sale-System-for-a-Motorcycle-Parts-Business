<?php
include "db_connection.php";

$q = isset($_GET['q']) ? $conn->real_escape_string($_GET['q']) : '';

$sql = "
    SELECT * FROM inventory 
    WHERE 
        prod_id LIKE '%$q%' OR 
        prod_name LIKE '%$q%' OR 
        prod_brand LIKE '%$q%' OR 
        prod_category LIKE '%$q%'
    ORDER BY prod_name ASC
";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        //display kagaya ng sa inventory format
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
    echo "<tr><td colspan='9'>No matching products found.</td></tr>";
}
?>
