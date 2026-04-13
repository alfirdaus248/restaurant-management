<html>
<head>
    <title>RESTAURANT</title>
    <link rel="stylesheet" type="text/css" href="styles.css">
</head>
    <center>
    <body>
    <h1 align="center">ADDING REVIEW</h1>
    <form method="post" action="prosesinsert_review.php">
        <table border="1">
            <tr>
                <td> DISH NAME </td>
                <td> : </td>
                <td>
                    <select name="menu_id" required>
                        <option value="">--CHOOSE DISH--</option>
                        <?php
                        include "koneksi.php";
                        $query = mysqli_query($koneksi, "SELECT * FROM menus");
                        while ($hasil = mysqli_fetch_array($query)) {
                            echo "<option value='$hasil[0]'>$hasil[1]</option>";
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td> RATING </td>
                <td> : </td>
                <td>
                    <select name="rating" required>
                        <option value="1">1 Star</option>
                        <option value="2">2 Stars</option>
                        <option value="3">3 Stars</option>
                        <option value="4">4 Stars</option>
                        <option value="5">5 Stars</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td> COMMENTS </td>
                <td> : </td>
                <td>
                    <input type="text" name="comments">
                </td>
            </tr>
            <tr>
                <td colspan="3" align="right"><button type="submit">SUBMIT</button></td>
            </tr>
        </table>
        <input type="hidden" name="customer_id" value="<?php echo $_SESSION['customer_id']; ?>">

    </form>
    <br>
    <form action="review.php">
        <input type="submit" value="GO BACK">
    </form>
    </body>
    </center>
</html>
