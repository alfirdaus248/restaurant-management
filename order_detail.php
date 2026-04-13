<?php
error_reporting(0);
include "koneksi.php";
session_start();

$order_id = $_GET['order_id'];

$order_items_query = mysqli_query($koneksi, "
    SELECT oi.*, m.menu_name, m.price, (oi.quantity * m.price) AS total_price
    FROM order_items oi
    JOIN menus m ON oi.menu_id = m.menu_id
    WHERE oi.order_id = '$order_id'
");

?>
<html>
<head>
    <title>RESTAURANT</title>
    <link rel="stylesheet" type="text/css" href="styles.css">
</head>
<center>
<body>
    <h1 align="center">ORDER ITEMS</h1>

    <table border="1">
        <tr>
            <th>Menu Item</th>
            <th>Quantity</th>
            <th>Price per Unit</th>
            <th>Total Price</th>
        </tr>
        <?php
        if (mysqli_num_rows($order_items_query) > 0) {
            while ($item = mysqli_fetch_assoc($order_items_query)) {
                $menu_name = $item['menu_name'];
                $quantity = $item['quantity'];
                $price_per_unit = $item['price'];
                $total_price = $item['total_price'];
                
                echo "<tr>
                        <td>$menu_name</td>
                        <td>$quantity</td>
                        <td>$price_per_unit</td>
                        <td>$total_price</td>
                      </tr>";
            }
        } else {
            echo '<tr><td colspan="4">No items found for this order.</td></tr>';
        }
        ?>
    </table>

    <?php
    if (isset($_SESSION['user_type'])) {
        $user_type = $_SESSION['user_type'];

        if ($user_type == 'customer') {
            $go_back_url = 'order_history.php';
        } else {
            $go_back_url = 'orders.php';
        }
    } else {
        $go_back_url = 'index.php';
    }
    ?>
    <br>
    <form action="<?php echo $go_back_url; ?>">
        <input type="submit" value="GO BACK">
    </form>
</body>
</center>
</html>
