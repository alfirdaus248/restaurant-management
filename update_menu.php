<html>
<head>
    <title>RESTAURANT</title>
    <link rel="stylesheet" type="text/css" href="styles.css">
</head>
    <center>
    <body>
    <?php
    include "koneksi.php";
    $menu_id = $_GET['menu_id'];
    $query = mysqli_query ($koneksi, "select * from menus where menu_id = '$menu_id'");
    $row = mysqli_fetch_array($query);
    ?>
    <h1 align="center">UPDATE MENU</h1>
    <form method="post" action="prosesupdate_menu.php">
    <input type="hidden" name="menu_id" value="<?php echo $menu_id; ?>">
    <table border="1">
        <tr>
            <td> DISH NAME </td>
            <td> : </td>
            <td> <input type="text" name="menu_name" required
            value="<?php echo $row['menu_name']; ?>"> </td>
        </tr>
        <tr>
            <td> DESCRIPTION </td>
            <td> : </td>
            <td> <input type="text" name="description"
            value="<?php echo $row['description']; ?>"> </td>
        </tr>
        <tr>
            <td> CATEGORY </td>
            <td> : </td>
            <td>
                <select name="category" required>
                    <option value="Appetizer" <?php echo ($row['category'] == 'Appetizer') ? 'selected' : ''; ?>>Appetizer</option>
                    <option value="Main Course" <?php echo ($row['category'] == 'Main Course') ? 'selected' : ''; ?>>Main Course</option>
                    <option value="Side Dish" <?php echo ($row['category'] == 'Side Dish') ? 'selected' : ''; ?>>Side Dish</option>
                    <option value="Dessert" <?php echo ($row['category'] == 'Dessert') ? 'selected' : ''; ?>>Dessert</option>
                    <option value="Drink" <?php echo ($row['category'] == 'Drink') ? 'selected' : ''; ?>>Drink</option>
                </select>
            </td>
        </tr>
        <tr>
            <td colspan="3" align="right"><button type="submit"> SUBMIT </button></td>
        </tr>
    </table>
    </form>
    <br>
    <form action="menu_form.php">
        <input type="submit" value="GO BACK">
    </form>
    </body>
    </center>
</html>
