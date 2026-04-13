<html>
<head>
    <title>RESTAURANT</title>
    <link rel="stylesheet" type="text/css" href="styles.css">
</head>
    <center>
    <body>
    <h1 align="center">INSERT NEW EMPLOYEE</h1>
    <form method="post" action="prosesinsert_employee.php">
    <table border="1">
        <tr>
            <td> NAME </td>
            <td> : </td>
            <td> <input type="text" name="name" required> </td>
        </tr>
        <tr>
            <td> EMAIL </td>
            <td> : </td>
            <td> <input type="text" name="email" required> </td>
        </tr>
        <tr>
            <td> PHONE NUMBER </td>
            <td> : </td>
            <td> <input type="text" name="phone_number"> </td>
        </tr>
        <tr>
            <td> ROLE </td>
            <td> : </td>
            <td><select name="role" required>
                <option value="Driver">Driver</option>
                <option value="Chef">Chef</option>
                <option value="Manager">Manager</option>
                </select>
            </td>
        </tr>
        <tr>
            <td> PASSWORD </td>
            <td> : </td>
            <td> <input type="password" name="password" required> </td>
        </tr>
        <tr>
            <td colspan="3" align="right"><button>SUBMIT</button></td>
        </tr>
    </table>
    </form>
    <br>
    <form action="employee.php">
        <input type="submit" value="GO BACK">
    </form>
    </body>
    </center>
</html>