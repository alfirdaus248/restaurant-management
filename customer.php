<?php
error_reporting(0);
include "koneksi.php";
?>
<html>
<head>
    <title>RESTAURANT</title>
    <link rel="stylesheet" type="text/css" href="styles.css">
</head>
<center>
<body>
    <h1 align="center">LIST OF CUSTOMERS</h1>
    <form action="" method="post">
        <input type="text" name="search_customer" placeholder="Enter name of customer...">
        <input type="submit" name="search" value="Search">
    </form>
    <table border="1">
        <tr>
            <th>NO</th>
            <th>NAME</th>
            <th>EMAIL</th>
            <th>PHONE NUMBER</th>
            <th>ADDRESS</th>
        </tr>
        <?php
        $query = $_POST['search_customer'];
        if ($query != '') {
            $show_customer = mysqli_query($koneksi, "SELECT * FROM customers WHERE name LIKE '%" . $query . "%' ORDER BY customer_id ASC");
        } else {
            $show_customer = mysqli_query($koneksi, "SELECT * FROM customers ORDER BY customer_id ASC");
        }
        if (mysqli_num_rows($show_customer) > 0) {
            $no = 1;
            while ($row = mysqli_fetch_assoc($show_customer)) {
                echo "<tr>
                    <td>$no</td>
                    <td>" . $row['name'] . "</td>
                    <td>" . $row['email'] . "</td>
                    <td>" . $row['phone_number'] . "</td>
                    <td>" . $row['address'] . "</td>
                </tr>";
                $no++;
            }
        } else {
            echo '<tr><td colspan="6">No Data.</td></tr>';
        }
        ?>
    </table>
    <br>
    <form action="index.php">
        <input type="submit" value="GO BACK">
    </form>
</body>
</center>
</html>
