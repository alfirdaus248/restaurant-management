<html>
<head>
    <title>RESTAURANT</title>
    <link rel="stylesheet" type="text/css" href="styles.css">
</head>
    <body>
    <div class="container">
    <h1 align="center">LOGIN</h1>
        <center>
        <form method="POST" action="proseslogin.php">
            <table align="center" border="2">
        <tr>
            <td> EMAIL </td>
            <td> : </td>
            <td> <input type="text" name="email" placeholder="type your email..."> </td>
        </tr>
        <br>
        <tr>
            <td> PASSWORD </td>
            <td> : </td>
            <td> <input type="password" name="password" placeholder="type your password..."> </td>
        </tr>
        <tr>
        <td colspan="3" align="right"><input type="submit" value="SUBMIT" style=padding:7px;>
        <input type="reset" value="RESET" style=padding:7px;>
        </td>
        </tr>
        </table>
        <br>
        <a href=register.php>Don't have an account? Click here</a>
        </form>
        <br>
        <br>
        <form action="index.php">
            <input type="submit" value="GO BACK">
        </form>
        </center>
    </div>
    </body>
</html>