<?php
error_reporting(0);
include "koneksi.php";

session_start();
$logged_in_customer_id = isset($_SESSION['customer_id']) ? $_SESSION['customer_id'] : null;
$logged_in_user_type = isset($_SESSION['user_type']) ? $_SESSION['user_type'] : null;
?>
<html>
<head>
    <title>RESTAURANT</title>
    <link rel="stylesheet" type="text/css" href="styles.css">
</head>
<center>
<body>
    <h1 align="center">LIST OF REVIEWS</h1>
    <form action="" method="post">
        <input type="text" name="search_review" placeholder="Enter food name...">
        <input type="submit" name="search" value="Search">
    </form>
    <table border="1">
        <tr>
            <th>NO</th>
            <th>REVIEWER</th>
            <th>DISH NAME</th>
            <th>RATING</th>
            <th>COMMENTS</th>
            <th>REVIEW DATE</th>
            <th>OPTION</th>
        </tr>
        <?php
        $query = $_POST['search_review'];

        if ($query != '') {
            $show_reviews = mysqli_query($koneksi, "SELECT * FROM reviews
                INNER JOIN customers ON customers.customer_id = reviews.customer_id
                INNER JOIN menus ON menus.menu_id = reviews.menu_id
                WHERE menus.menu_name LIKE '%" . $query . "%'
                ORDER BY reviews.review_date DESC");
        } else {
            $show_reviews = mysqli_query($koneksi, "SELECT * FROM reviews
                INNER JOIN customers ON customers.customer_id = reviews.customer_id
                INNER JOIN menus ON menus.menu_id = reviews.menu_id
                ORDER BY reviews.review_date DESC");
        }

        if (mysqli_num_rows($show_reviews) > 0) {
            $no = 1;
            while ($row = mysqli_fetch_assoc($show_reviews)) {
                $review_customer_id = $row['customer_id'];

                if ($logged_in_customer_id == $review_customer_id) {
                    $update_delete_buttons = "<a href='update_review.php?review_id={$row['review_id']}'>UPDATE</a> ||
                                              <a href='delete_review.php?review_id={$row['review_id']}'>DELETE</a>";
                } else {
                    $update_delete_buttons = "N/A";
                }

                echo "<tr>
                    <td>$no</td>
                    <td>" . $row['name'] . "</td>
                    <td>" . $row['menu_name'] . "</td>
                    <td>" . $row['rating'] . "</td>
                    <td>" . $row['comments'] . "</td>
                    <td>" . $row['review_date'] . "</td>
                    <td>$update_delete_buttons</td>
                </tr>";
                $no++;
            }
        } else {
            echo '<tr><td colspan="7">No data.</td></tr>';
        }
        ?>
    </table>
    <br>
    <?php
    if ($logged_in_user_type != 'owner') {
        echo '<form action="insert_review.php">
                <input type="submit" value="INSERT">
              </form>';
    }
    ?>
    <form action="index.php">
        <input type="submit" value="GO BACK">
    </form>
</body>
</center>
</html>
