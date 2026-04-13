<?php
include "koneksi.php";

if (isset($_POST['assign_driver'])) {
    $order_id = $_POST['order_id'];
    $employee_id = $_POST['employee_id'];

    if ($employee_id != '') {
        $update_driver_query = "UPDATE orders SET employee_id = '$employee_id' WHERE order_id = '$order_id'";
        if (mysqli_query($koneksi, $update_driver_query)) {
            echo "<script>alert('Driver assigned successfully!');</script>";
        } else {
            echo "<script>alert('Error assigning driver: " . mysqli_error($koneksi) . "');</script>";
        }
    }
}

if (isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];

    if ($status != '') {
        $update_status_query = "UPDATE orders SET status = '$status' WHERE order_id = '$order_id'";
        if (mysqli_query($koneksi, $update_status_query)) {
            echo "<script>alert('Status updated successfully!');</script>";
        } else {
            echo "<script>alert('Error updating status: " . mysqli_error($koneksi) . "');</script>";
        }
    }
}

$search_query = '';
if (isset($_POST['search_order']) && $_POST['search_order'] != '') {
    $search_query = $_POST['search_order'];
}

$query = "SELECT orders.order_id, orders.order_date, customers.address, orders.total_amount, orders.payment_method, orders.status, 
                 customers.name AS customer_name, employees.name AS driver_name, employees.employee_id 
          FROM orders 
          LEFT JOIN customers ON customers.customer_id = orders.customer_id 
          LEFT JOIN employees ON employees.employee_id = orders.employee_id";

if ($search_query != '') {
    $query .= " WHERE customers.name LIKE '%" . $search_query . "%'";
}

$show_order = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders</title>
    <link rel="stylesheet" type="text/css" href="styles.css">
</head>
<body>
    <center>
        <h1>Manage Orders</h1>

        <form method="POST" action="">
            <input type="text" name="search_order" placeholder="Enter customer name..." value="<?php echo isset($_POST['search_order']) ? $_POST['search_order'] : ''; ?>">
            <input type="submit" value="Search">
        </form>

        <br>

        <table border="1">
            <tr>
                <th>No</th>
                <th>Order Date</th>
                <th>Customer Name</th>
                <th>Assigned Driver</th>
                <th>Delivery Address</th>
                <th>Total Amount</th>
                <th>Payment Method</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>

            <?php
            if (mysqli_num_rows($show_order) > 0) {
                $no = 1;
                while ($row = mysqli_fetch_assoc($show_order)) {
                    $order_id = $row['order_id'];
                    $order_date = $row['order_date'];
                    $customer_name = $row['customer_name'];
                    $address = $row['address'];
                    $total_amount = $row['total_amount'];
                    $payment_method = $row['payment_method'];
                    $status = $row['status'];
                    $driver_name = $row['driver_name'] ? $row['driver_name'] : 'Not Assigned';
                    $employee_id = $row['employee_id'];

                    $driver_dropdown = "<form method='POST' action='' style='display:inline;'>
                                        <input type='hidden' name='order_id' value='{$order_id}'>
                                        <select name='employee_id'>";
                    $driver_dropdown .= "<option value='' " . ($employee_id ? '' : 'selected') . ">Select Driver</option>";

                    $drivers = mysqli_query($koneksi, "SELECT * FROM employees WHERE role = 'driver'");
                    while ($driver = mysqli_fetch_assoc($drivers)) {
                        $selected = ($driver['employee_id'] == $employee_id) ? 'selected' : '';
                        $driver_dropdown .= "<option value='{$driver['employee_id']}' {$selected}>{$driver['name']}</option>";
                    }
                    $driver_dropdown .= "</select>
                                        <input type='submit' name='assign_driver' value='Assign Driver'>
                                      </form>";

                    $status_dropdown = "<form method='POST' action='' style='display:inline;'>
                                        <input type='hidden' name='order_id' value='{$order_id}'>
                                        <select name='status'>";

                    $status_options = ['Pending', 'Cooking', 'Delivering', 'Completed'];
                    foreach ($status_options as $option) {
                        $selected = ($status == $option) ? 'selected' : '';
                        $status_dropdown .= "<option value='{$option}' {$selected}>{$option}</option>";
                    }

                    $status_dropdown .= "</select>
                                         <input type='submit' name='update_status' value='Update Status'>
                                         </form>";

                    echo "<tr>
                        <td>{$no}</td>
                        <td>{$order_date}</td>
                        <td>{$customer_name}</td>
                        <td>{$driver_dropdown}</td>
                        <td>{$address}</td>
                        <td>{$total_amount}</td>
                        <td>{$payment_method}</td>
                        <td>{$status_dropdown}</td>
                        <td><a href='order_detail.php?order_id={$order_id}'>Details</a></td>
                    </tr>";
                    $no++;
                }
            } else {
                echo '<tr><td colspan="8">No orders found.</td></tr>';
            }
            ?>
        </table>

        <br>

        <form action="index.php">
            <input type="submit" value="Go Back">
        </form>
    </center>
</body>
</html>
