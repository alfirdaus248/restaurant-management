<html>
<head>
    <title>RESTAURANT</title>
    <link rel="stylesheet" type="text/css" href="styles.css">
</head>
    <center>
    <body>
    <?php
    include "koneksi.php";
    $ingredient_id = $_GET['ingredient_id'];
    $query = mysqli_query ($koneksi, "select * from ingredients where ingredient_id = '$ingredient_id'");
    $row = mysqli_fetch_array($query);
    ?>
    <h1 align="center">UPDATE INGREDIENT</h1>
    <form method="post" action="prosesupdate_ingredient.php">
    <input type="hidden" name="ingredient_id" value="<?php echo $ingredient_id; ?>">
    <table border="1">
        <tr>
            <td> NAME </td>
            <td> : </td>
            <td> <input type="text" name="ingredient_name" required
            value="<?php echo $row['ingredient_name']; ?>"> </td>
        </tr>
        <tr>
            <td> DESCRIPTION </td>
            <td> : </td>
            <td> <input type="text" name="description"
            value="<?php echo $row['description']; ?>"> </td>
        </tr>
        <tr>
            <td> UNIT OF MEASURE </td>
            <td> : </td>
            <td> <input type="text" name="unit_of_measure" required
            value="<?php echo $row['unit_of_measure']; ?>"> </td>
        </tr>
        <tr>
            <td> PRICE PER UNIT </td>
            <td> : </td>
            <td> <input type="text" name="price_per_unit" required
            value="<?php echo $row['price_per_unit']; ?>"> </td>
        </tr>
        <tr>
            <td> STOCK </td>
            <td> : </td>
            <td> <input type="text" name="stock"
            value="<?php echo $row['stock']; ?>"> </td>
        </tr>
        <tr>
            <td colspan="3" align="right"><button type="submit"> SUBMIT </button></td>
        </tr>
    </table>
    </form>
    <br>
    <form action="ingredients.php">
        <input type="submit" value="GO BACK">
    </form>
    </body>
    </center>
</html>