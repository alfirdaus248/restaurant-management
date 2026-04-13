<html>
<head>
    <title>RESTAURANT</title>
    <link rel="stylesheet" type="text/css" href="styles.css">
</head>
    <center>
    <body>
    <?php
    include "koneksi.php";
    $review_id = $_GET['review_id'];

    // Adjusted query to include menu_name from the menus table
    $query = mysqli_query($koneksi, "SELECT reviews.*, menus.menu_name FROM reviews 
                                      INNER JOIN menus ON menus.menu_id = reviews.menu_id
                                      WHERE review_id = '$review_id'");
    $row = mysqli_fetch_array($query);

    // Check if the row is fetched correctly
    if (!$row) {
        echo "Review not found!";
        exit;
    }
    ?>
    <h1 align="center">UPDATE YOUR REVIEW</h1>
    <form method="post" action="prosesupdate_review.php">
    <input type="hidden" name="review_id" value="<?php echo $review_id; ?>">
    <table border="1">
        <tr>
            <td> DISH NAME </td>
            <td> : </td>
            <td> 
                <select name="menu_id" required>
                    <option value="<?php echo $row['menu_id']; ?>"><?php echo $row['menu_name']; ?></option>
                    <?php
                    // Fetch all menu items to show in the dropdown
                    $menu_query = mysqli_query($koneksi, "SELECT * FROM menus");
                    while ($menu_row = mysqli_fetch_array($menu_query)) {
                        echo "<option value='{$menu_row['menu_id']}'> {$menu_row['menu_name']} </option>";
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
                    <option value="1" <?php echo ($row['rating'] == 1) ? 'selected' : ''; ?>>1 Star</option>
                    <option value="2" <?php echo ($row['rating'] == 2) ? 'selected' : ''; ?>>2 Stars</option>
                    <option value="3" <?php echo ($row['rating'] == 3) ? 'selected' : ''; ?>>3 Stars</option>
                    <option value="4" <?php echo ($row['rating'] == 4) ? 'selected' : ''; ?>>4 Stars</option>
                    <option value="5" <?php echo ($row['rating'] == 5) ? 'selected' : ''; ?>>5 Stars</option>
                </select>
            </td>
        </tr>
        <tr>
            <td> COMMENTS </td>
            <td> : </td>
            <td> 
                <input type="text" name="comments" value="<?php echo $row['comments']; ?>">
            </td>
        </tr>
        <tr>
            <td colspan="3" align="right"><button type="submit">SUBMIT</button></td>
        </tr>
    </table>
    </form>
    <br>
    <form action="review.php">
        <input type="submit" value="GO BACK">
    </form>
    </body>
    </center>
</html>
