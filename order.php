<?php
session_start();
include "koneksi.php";
$customer_id = isset($_SESSION['customer_id']) ? $_SESSION['customer_id'] : null;
if (!$customer_id) {
    header("Location: login.php");
    exit;
}
$menu_ids = isset($_POST['menu_ids']) ? $_POST['menu_ids'] : [];
$quantities = isset($_POST['quantity']) ? $_POST['quantity'] : [];
$status = 'Pending';
$payment_method = isset($_POST['payment_method']) ? $_POST['payment_method'] : [];
$total_amount = 0;
mysqli_begin_transaction($koneksi);

try {
    $query = "INSERT INTO orders (customer_id, total_amount, payment_method, status) 
              VALUES ('$customer_id', 0, '$payment_method', '$status')";
    if (!mysqli_query($koneksi, $query)) {
        throw new Exception("Error inserting into orders table: " . mysqli_error($koneksi));
    }
    $order_id = mysqli_insert_id($koneksi);
    $order_items = [];
    foreach ($menu_ids as $menu_id) {
        if (isset($quantities[$menu_id]) && $quantities[$menu_id] > 0) {
            $menu_query = "SELECT price FROM menus WHERE menu_id = '$menu_id'";
            $menu_result = mysqli_query($koneksi, $menu_query);
            if (!$menu_result || mysqli_num_rows($menu_result) == 0) {
                throw new Exception("Menu item with menu_id $menu_id not found.");
            }
            $menu_row = mysqli_fetch_assoc($menu_result);
            $unit_price = $menu_row['price'];
            $quantity = $quantities[$menu_id];
            $total_price = $unit_price * $quantity;
            $total_amount += $total_price;
            $order_items[] = "('$order_id', '$menu_id', '$quantity', '$unit_price', '$total_price')";
        }
    }
    if (!empty($order_items)) {
        $order_items_query = "INSERT INTO order_items (order_id, menu_id, quantity, unit_price, total_price) 
                              VALUES " . implode(", ", $order_items);
        if (!mysqli_query($koneksi, $order_items_query)) {
            throw new Exception("Error inserting into order_items table: " . mysqli_error($koneksi));
        }
    } else {
        throw new Exception("No valid menu items selected.");
    }
    $update_order_query = "UPDATE orders 
                           SET total_amount = '$total_amount' 
                           WHERE order_id = '$order_id'";
    if (!mysqli_query($koneksi, $update_order_query)) {
        throw new Exception("Error updating total amount in orders table: " . mysqli_error($koneksi));
    }
    mysqli_commit($koneksi);
    echo "<script>
        alert('Order has been placed successfully!');
        window.location.href = 'order_history.php';
    </script>";

} catch (Exception $e) {
    mysqli_roll_back($koneksi);
    echo "<script>
        alert('Error: " . $e->getMessage() . "');
        window.location.href = 'index.php';
    </script>";
}
?>
