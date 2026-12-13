
<?php

require_once('database.php');

// Get all products from the database
function get_all_products()
{
    $conn = get_db_conn();

    $query = "SELECT * FROM products ORDER BY ProductNo";

    $result = mysqli_query($conn, $query);

    if (!$result) {
        die("Query failed: " . mysqli_error($conn));
    }

    mysqli_close($conn);

    return $result;
}

?>
