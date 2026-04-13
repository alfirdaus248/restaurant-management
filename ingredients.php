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
        <h1 align="center">LIST OF INGREDIENTS</h1>
        <form action="" method="post">
            <input type="text" name="search_ingredients" placeholder="Enter ingredients name...">
            <input type="submit" name="search" value="Search">
            <table border="1">
                <tr>
                    <th>NO</th>
                    <th>INGREDIENT NAME</th>
                    <th>DESCRIPTION</th>
                    <th>UNIT OF MEASURE</th>
                    <th>PRICE PER UNIT</th>
                    <th>STOCK</th>
                    <th>OPTION</th>
                </tr>
                <?php
                $query = $_POST['search_ingredients'];
                if ($query != '') {
                    $show_ingredients = mysqli_query($koneksi, "SELECT * FROM ingredients WHERE ingredient_name LIKE '%" . $query . "%' ORDER BY ingredient_id ASC");
                } else {
                    $show_ingredients = mysqli_query($koneksi, "SELECT * FROM ingredients ORDER BY ingredient_id ASC");
                }
                if (mysqli_num_rows($show_ingredients)) {
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($show_ingredients)) {
                        echo "<tr>
                            <th>{$no}</th>
                            <td>{$row['ingredient_name']}</td>
                            <td>{$row['description']}</td>
                            <td>{$row['unit_of_measure']}</td>
                            <td>{$row['price_per_unit']}</td>
                            <td>{$row['stock']}</td>
                            <td>
                                <!-- Correctly using single quotes for href -->
                                <a href='update_ingredient.php?ingredient_id={$row['ingredient_id']}'>UPDATE</a>
                            </td>
                        </tr>";
                        $no++;
                    }
                } else {
                    echo '<tr><td colspan="7">No data.</td></tr>';
                }
                ?>
            </table>
        </form>
        <br>
        <form action="insert_ingredient.php">
            <input type="submit" value="INSERT">
        </form>
        <form action="index.php">
            <input type="submit" value="GO BACK">
        </form>
    </body>
    </center>
</html>
