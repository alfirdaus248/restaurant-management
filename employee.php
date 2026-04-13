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
    <h1 align="center">LIST OF EMPLOYEES</h1>
    <form action="" method="post">
        <input type="text" name="search_employee" placeholder="Enter employee's name...">
        <input type="submit" name="search" value="Search">
    </form>

    <table border="1">
        <tr>
            <th>NO</th>
            <th>NAME</th>
            <th>EMAIL</th>
            <th>PHONE NUMBER</th>
            <th>ROLE</th>
        </tr>
        <?php
        $query = $_POST['search_employee'];
        if ($query != '') {
            $show_employee = mysqli_query($koneksi, "SELECT * FROM employees WHERE name LIKE '%" . $query . "%' ORDER BY employee_id ASC");
        } else {
            $show_employee = mysqli_query($koneksi, "SELECT * FROM employees ORDER BY employee_id ASC");
        }

        if (mysqli_num_rows($show_employee)) {
            $no = 1;
            while ($row = mysqli_fetch_assoc($show_employee)) {
                echo "<tr>
                    <td>$no</td>
                    <td>" . $row['name'] . "</td>
                    <td>" . $row['email'] . "</td>
                    <td>" . $row['phone_number'] . "</td>
                    <td>
                        <form action='update_role.php' method='POST'>
                            <select name='new_role'>
                                <option value='Chef' " . ($row['role'] == 'Chef' ? 'selected' : '') . ">Chef</option>
                                <option value='Driver' " . ($row['role'] == 'Driver' ? 'selected' : '') . ">Driver</option>
                                <option value='Manager' " . ($row['role'] == 'Manager' ? 'selected' : '') . ">Manager</option>
                            </select>
                            <input type='hidden' name='employee_id' value='" . $row['employee_id'] . "'>
                            <button type='submit'>Update Role</button>
                        </form>
                    </td>
                </tr>";
                $no++;
            }
        } else {
            echo '<tr><td colspan="6">No Data</td></tr>';
        }
        ?>
    </table>
    <br>
    <form action="insert_employee.php">
        <input type="submit" value="INSERT">
    </form>
    <form action="index.php">
        <input type="submit" value="GO BACK">
    </form>
</body>
</center>
</html>
