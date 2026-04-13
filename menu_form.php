<?php
error_reporting(0);
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cook'])) {
    $menu_id = $_POST['menu_id'];
    $cook_quantity = $_POST['cook_quantity'];
    $menu_query = mysqli_query($koneksi, "SELECT * FROM menus WHERE menu_id = '$menu_id'");
    $menu = mysqli_fetch_assoc($menu_query);
    $ingredients_query = mysqli_query($koneksi, "SELECT mi.*, i.ingredient_name, i.stock 
                                                  FROM menu_ingredients mi
                                                  JOIN ingredients i ON mi.ingredient_id = i.ingredient_id
                                                  WHERE mi.menu_id = '$menu_id'");

    $min_cookable = PHP_INT_MAX;
    $ingredients_needed = [];
    while ($ingredient = mysqli_fetch_assoc($ingredients_query)) {
        $ingredient_stock = $ingredient['stock'];
        $ingredient_quantity_needed = $ingredient['quantity'];
        $max_cookable_for_ingredient = floor($ingredient_stock / $ingredient_quantity_needed);

        if ($max_cookable_for_ingredient < $min_cookable) {
            $min_cookable = $max_cookable_for_ingredient;
        }
        $ingredients_needed[$ingredient['ingredient_id']] = [
            'ingredient_name' => $ingredient['ingredient_name'],
            'quantity_needed' => $ingredient_quantity_needed
        ];
    }
    if ($cook_quantity <= $min_cookable) {
        $new_stock_amount = $menu['stock_amount'] + $cook_quantity;
        $update_stock_query = mysqli_query($koneksi, "UPDATE menus SET stock_amount = '$new_stock_amount' WHERE menu_id = '$menu_id'");
        mysqli_data_seek($ingredients_query, 0);
        while ($ingredient = mysqli_fetch_assoc($ingredients_query)) {
            $ingredient_id = $ingredient['ingredient_id'];
            $ingredient_quantity_needed = $ingredient['quantity'];
            $ingredient_stock = $ingredient['stock'];
            $new_ingredient_stock = $ingredient_stock - ($ingredient_quantity_needed * $cook_quantity);
            $update_ingredient_stock = mysqli_query($koneksi, "UPDATE ingredients SET stock = '$new_ingredient_stock' WHERE ingredient_id = '$ingredient_id'");

            if (!$update_ingredient_stock) {
                echo "Error updating ingredient stock: " . mysqli_error($koneksi) . "<br>";
                break;
            }
        }
        if ($update_stock_query) {
            echo "$cook_quantity dishes of {$menu['menu_name']} cooked successfully!<br>";
        } else {
            echo "Error updating menu stock: " . mysqli_error($koneksi) . "<br>";
        }
    } else {
        echo "You cannot cook more than $min_cookable dishes based on the available stock.<br>";
    }
}
?>

<html>
<head>
    <title>RESTAURANT</title>
    <link rel="stylesheet" type="text/css" href="styles.css">
</head>
<center>
<body>
    <h1 align="center">CURRENT MENU</h1>
    <form action="" method="post">
        <input type="text" name="search_menu" placeholder="Enter menu name...">
        <input type="submit" name="search" value="Search">
        <table border="1">
            <tr>
                <th>NO</th>
                <th>DISH NAME</th>
                <th>DESCRIPTION</th>
                <th>CATEGORY</th>
                <th>PRICE</th>
                <th>STOCK</th>
                <th>OPTION</th>
                <th>COOK</th>
            </tr>
            <?php
            $query = $_POST['search_menu'];
            if ($query != '') {
                $show_menu = mysqli_query($koneksi, "SELECT * FROM menus WHERE menu_name LIKE '%" . $query . "%' ORDER BY menu_id ASC");
            } else {
                $show_menu = mysqli_query($koneksi, "SELECT * FROM menus ORDER BY menu_id ASC");
            }

            if (mysqli_num_rows($show_menu)) {
                $no = 1;
                while ($row = mysqli_fetch_assoc($show_menu)) {
                    $menu_id = $row['menu_id'];
                    $ingredients_query = mysqli_query($koneksi, "SELECT mi.*, i.stock 
                                                                  FROM menu_ingredients mi
                                                                  JOIN ingredients i ON mi.ingredient_id = i.ingredient_id
                                                                  WHERE mi.menu_id = '$menu_id'");

                    $min_cookable = PHP_INT_MAX;
                    while ($ingredient = mysqli_fetch_assoc($ingredients_query)) {
                        $ingredient_stock = $ingredient['stock'];
                        $ingredient_quantity_needed = $ingredient['quantity'];
                        $max_cookable_for_ingredient = floor($ingredient_stock / $ingredient_quantity_needed);

                        if ($max_cookable_for_ingredient < $min_cookable) {
                            $min_cookable = $max_cookable_for_ingredient;
                        }
                    }
                    $disabled = '';
                    $max_quantity = ($min_cookable > 0) ? $min_cookable : 0;
                    if ($max_quantity <= 0) {
                        $disabled = 'disabled';
                    }

                    echo "<tr>
                        <th>{$no}</th>
                        <td>{$row['menu_name']}</td>
                        <td>{$row['description']}</td>
                        <td>{$row['category']}</td>
                        <td>{$row['price']}</td>
                        <td>{$row['stock_amount']}</td>
                        <td>
                            <a href='update_menu.php?menu_id={$row['menu_id']}'>UPDATE</a> ||
                            <a href='ingredient_menu.php?menu_id={$row['menu_id']}'>INGREDIENT</a>
                        </td>
                        <td>
                            <form method='post' action='menu_form.php'>
                                <input type='hidden' name='menu_id' value='{$row['menu_id']}'>
                                <input type='number' name='cook_quantity' min='1' max='$max_quantity' placeholder='Max: $max_quantity' value='1' required $disabled>
                                <input type='submit' name='cook' value='Cook' $disabled>
                            </form>
                        </td>
                    </tr>";
                    $no++;
                }
            } else {
                echo '<tr><td colspan="8">No data.</td></tr>';
            }
            ?>
        </table>
    </form>
    <br>
    <form action="insert_menu.php">
        <input type="submit" value="INSERT">
    </form>
    <form action="index.php">
        <input type="submit" value="GO BACK">
    </form>
</body>
</center>
</html>
