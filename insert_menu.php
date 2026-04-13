<html>
<head>
    <title>RESTAURANT</title>
    <link rel="stylesheet" type="text/css" href="styles.css">
</head>
    <center>
    <body>
    <h1 align="center">NEW MENU</h1>
    <form method="post" action="prosesinsert_menu.php">
    <table border="1">
        <tr>
            <td> DISH NAME </td>
            <td> : </td>
            <td> <input type="text" name="menu_name" required> </td>
        </tr>
        <tr>
            <td> DESCRIPTION </td>
            <td> : </td>
            <td> <input type="text" name="description"> </td>
        </tr>
        <tr>
            <td> CATEGORY </td>
            <td> : </td>
            <td><select name="category" required>
                <option value="Appetizer">Appetizer</option>
                <option value="Main Course">Main Course</option>
                <option value="Side Dish">Side Dish</option>
                <option value="Dessert">Dessert</option>
                <option value="Drink">Drink</option>
                </select>
            </td>
        </tr>
        <tr>
            <td colspan="3" align="right"><button>SUBMIT</button></td>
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