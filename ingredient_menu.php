<?php
error_reporting(0);
include "koneksi.php";
$menu_id = $_GET['menu_id'];
$menu_query = mysqli_query($koneksi, "SELECT * FROM menus WHERE menu_id = '$menu_id'");
$menu = mysqli_fetch_assoc($menu_query);
$ingredients_query = mysqli_query($koneksi, "SELECT * FROM ingredients ORDER BY ingredient_name ASC");

if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $delete_query = mysqli_query($koneksi, "DELETE FROM menu_ingredients WHERE menu_ingredient_id = '$delete_id'");

    if ($delete_query) {
        echo "Ingredient deleted successfully!<br>";
        $total_ingredient_cost_query = mysqli_query($koneksi, "SELECT SUM(ingredient_cost) AS total_cost FROM menu_ingredients WHERE menu_id = '$menu_id'");
        $total_ingredient_cost_result = mysqli_fetch_assoc($total_ingredient_cost_query);
        $total_ingredient_cost = $total_ingredient_cost_result['total_cost'];
        if ($total_ingredient_cost == 0) {
            $final_price = 0.00;
        } else {
            $labor_cost = 2.50; 
            $overhead_cost = 1.00;
            $total_base_cost = $total_ingredient_cost + $labor_cost + $overhead_cost;
            $profit_margin = 0.60;
            $final_price = $total_base_cost / (1 - $profit_margin);
            $final_price = round($final_price, 2);
        }
        $update_price_query = mysqli_query($koneksi, "UPDATE menus SET price = '$final_price' WHERE menu_id = '$menu_id'");

        if (!$update_price_query) {
            echo "Error updating menu price: " . mysqli_error($koneksi) . "<br>";
        }
    } else {
        echo "Error deleting ingredient: " . mysqli_error($koneksi) . "<br>";
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ingredient_id = $_POST['ingredient_id'];
    $quantity = $_POST['quantity'];
    $measurement_unit = $_POST['measurement_unit'];
    $ingredient_query = mysqli_query($koneksi, "SELECT * FROM ingredients WHERE ingredient_id = '$ingredient_id'");
    $ingredient = mysqli_fetch_assoc($ingredient_query);
    $ingredient_cost = $ingredient['price_per_unit'] * $quantity;
    $insert_query = mysqli_query($koneksi, "INSERT INTO menu_ingredients (menu_id, ingredient_id, quantity, measurement_unit, ingredient_cost) 
                                             VALUES ('$menu_id', '$ingredient_id', '$quantity', '$measurement_unit', '$ingredient_cost')");

    if ($insert_query) {
        echo "Ingredient added successfully!<br>";

        $total_ingredient_cost_query = mysqli_query($koneksi, "SELECT SUM(ingredient_cost) AS total_cost FROM menu_ingredients WHERE menu_id = '$menu_id'");
        $total_ingredient_cost_result = mysqli_fetch_assoc($total_ingredient_cost_query);
        $total_ingredient_cost = $total_ingredient_cost_result['total_cost'];

        if ($total_ingredient_cost == 0) {
            $final_price = 0.00;
        } else {
            $labor_cost = 2.50; 
            $overhead_cost = 1.00;
            $total_base_cost = $total_ingredient_cost + $labor_cost + $overhead_cost;
            $profit_margin = 0.60;
            $final_price = $total_base_cost / (1 - $profit_margin);
            $final_price = round($final_price, 2);
        }
        $update_price_query = mysqli_query($koneksi, "UPDATE menus SET price = '$final_price' WHERE menu_id = '$menu_id'");

        if (!$update_price_query) {
            echo "Error updating menu price: " . mysqli_error($koneksi) . "<br>";
        }
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
$menu_query = mysqli_query($koneksi, "SELECT * FROM menus WHERE menu_id = '$menu_id'");
$menu = mysqli_fetch_assoc($menu_query);

?>

<html>
<head>
    <title>RESTAURANT</title>
    <link rel="stylesheet" type="text/css" href="styles.css">
    <script type="text/javascript">
        function updateMeasurementUnit() {
            var ingredientId = document.getElementById('ingredient_id').value;
            var unitField = document.getElementById('measurement_unit');
            if (ingredientId === "") {
                unitField.value = "";
                return;
            }
            
            var xhr = new XMLHttpRequest();
            xhr.open("GET", "get_ingredient_unit.php?ingredient_id=" + ingredientId, true);
            xhr.onreadystatechange = function() {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    var response = JSON.parse(xhr.responseText);
                    unitField.value = response.unit_of_measure;
                }
            };
            xhr.send();
        }
    </script>
</head>
<center>
<body>
    <h1 align="center">Add Ingredients to <?php echo $menu['menu_name']; ?></h1>

    <form action="ingredient_menu.php?menu_id=<?php echo $menu_id; ?>" method="post">
        <table border="1">
            <tr>
                <th>Ingredient</th>
                <th>Quantity</th>
                <th>Measurement Unit</th>
                <th> </th>
            </tr>
            <tr>
                <td>
                    <select name="ingredient_id" id="ingredient_id" onchange="updateMeasurementUnit()">
                        <option value="">Select Ingredient</option>
                        <?php while ($ingredient = mysqli_fetch_assoc($ingredients_query)) { 
                            echo "<option value='{$ingredient['ingredient_id']}'>{$ingredient['ingredient_name']}</option>";
                        } ?>
                    </select>
                </td>
                <td><input type="number" name="quantity" min="0.01" step="0.01" required></td>
                <td><input type="text" name="measurement_unit" id="measurement_unit" required></td>
                <td><input type="submit" value="Add Ingredient"></td>
            </tr>
        </table>
    </form>

    <h2 align="center">Ingredients in this Menu</h2>
    <table border="1">
        <tr>
            <th>Ingredient</th>
            <th>Quantity</th>
            <th>Measurement Unit</th>
            <th>Ingredient Cost</th>
            <th>Action</th>
        </tr>

        <?php
        $menu_ingredients_query = mysqli_query($koneksi, "SELECT mi.*, i.ingredient_name FROM menu_ingredients mi
                                                          JOIN ingredients i ON mi.ingredient_id = i.ingredient_id 
                                                          WHERE mi.menu_id = '$menu_id'");
        while ($menu_ingredient = mysqli_fetch_assoc($menu_ingredients_query)) {
            echo "<tr>
                    <td>{$menu_ingredient['ingredient_name']}</td>
                    <td>{$menu_ingredient['quantity']}</td>
                    <td>{$menu_ingredient['measurement_unit']}</td>
                    <td>{$menu_ingredient['ingredient_cost']}</td>
                    <td><a href='ingredient_menu.php?menu_id=$menu_id&delete_id={$menu_ingredient['menu_ingredient_id']}'>Delete</a></td>
                  </tr>";
        }
        ?>
    </table>

    <h2 align="center">Total Menu Price: <?php echo number_format($menu['price'], 2); ?></h2>

    <br>
    <form action="menu_form.php">
        <input type="submit" value="Go Back">
    </form>

</body>
</center>
</html>
