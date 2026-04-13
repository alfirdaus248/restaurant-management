<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}
$customer_id = $_SESSION['customer_id'];

$query = "
    SELECT o.order_id, o.order_date, o.status, o.total_amount, o.payment_method, e.name AS employee_name
    FROM orders o
    LEFT JOIN employees e ON o.employee_id = e.employee_id
    WHERE o.customer_id = '$customer_id'
    ORDER BY o.order_date DESC
";
$result = mysqli_query($koneksi, $query);
?>

<html>
<head>
    <title>RESTAURANT</title>
    <link rel="stylesheet" type="text/css" href="styles.css">
</head>
<body>
    <h1 align="center">Your Order History</h1>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <table border="1" align="center">
            <tr>
                <th>Order Date</th>
                <th>Driver</th>
                <th>Total Amount</th>
                <th>Payment Method</th>
                <th>Status</th>
                <th> </th>
            </tr>
            <?php
            while ($row = mysqli_fetch_assoc($result)) {
                $order_id = $row['order_id'];
                $order_date = $row['order_date'];
                $employee_name = $row['employee_name'];
                $total_amount = $row['total_amount'];
                $payment_method = $row['payment_method'];
                $status = $row['status'];
                ?>

                <tr>
                    <td style="display:none;"><?php echo $order_id; ?></td>
                    <td><?php echo $order_date; ?></td>
                    <td><?php echo $employee_name ? $employee_name : 'N/A'; ?></td>
                    <td><?php echo $total_amount; ?></td>
                    <td><?php echo $payment_method; ?></td>
                    <td><?php echo $status; ?></td>
                    <td>
                        <a href="order_detail.php?order_id=<?php echo $order_id; ?>">DETAIL</a>
                    </td>
                </tr>

            <?php } ?>
        </table>
    <?php else: ?>
        <p align="center">You have no orders yet.</p>
    <?php endif; ?>

    <br><br>
    <form action="index.php" align="center">
        <input type="submit" value="Go Back">
    </form>
</body>
</html>
