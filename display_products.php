
<?php

require_once('../controller/products_controller.php');

$product_arr = get_products();

?>

<!DOCTYPE html>
<html>

<head>
    <title>Week4 PA - Amarren Hopkins</title>

    <link rel="stylesheet" href="styles.css">

</head>

<body>

    <h2>Current Products:</h2>

    <table>

        <tr style="font-size:large;">
            <th>Product #</th>
            <th>Name</th>
            <th>Type</th>
        </tr>

        <?php foreach ($product_arr as $product): ?>

        <tr>

            <td>
                <?php echo htmlspecialchars($product["ProductNo"]); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($product["Name"]); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($product["Type"]); ?>
            </td>

        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
