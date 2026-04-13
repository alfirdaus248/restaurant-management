<html>
<head>
    <title>RESTAURANT</title>
    <link rel="stylesheet" type="text/css" href="styles.css">
</head>
    <center>
    <body>
    <h1 align="center">NEW INGREDIENT</h1>
    <form method="post" action="prosesinsert_ingredients.php">
    <table border="1">
        <tr>
            <td> NAME </td>
            <td> : </td>
            <td> <input type="text" name="ingredient_name" required> </td>
        </tr>
        <tr>
            <td> DESCRIPTION </td>
            <td> : </td>
            <td> <input type="text" name="description"> </td>
        </tr>
        <tr>
            <td> UNIT OF MEASURE </td>
            <td> : </td>
            <td> <input type="text" name="unit_of_measure" required> </td>
        </tr>
        <tr>
            <td> PRICE PER UNIT </td>
            <td> : </td>
            <td> <input type="text" name="price_per_unit" required> </td>
        </tr>
        <tr>
            <td> STOCK </td>
            <td> : </td>
            <td> <input type="text" name="stock"> </td>
        </tr>
        <tr>
            <td colspan="3" align="right"><button>SUBMIT</button></td>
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