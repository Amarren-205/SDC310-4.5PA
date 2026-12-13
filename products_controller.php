

<?php

require_once('../model/products_db.php');

// Get all products
function get_products()
{
    $product_rows = get_all_products();

    $products = array();

    if ($product_rows) {

        $index = 0;

        while ($row = mysqli_fetch_assoc($product_rows)) {

            $products[$index]["ProductNo"] = $row["ProductNo"];
            $products[$index]["Name"] = $row["NAME"];
            $products[$index]["Type"] = $row["TYPE"];

            $index++;
        }
    }

    return $products;
}

?>

