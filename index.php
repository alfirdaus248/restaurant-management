<?php
session_start();
$loggedIn = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
$userType = isset($_SESSION['user_type']) ? $_SESSION['user_type'] : 'guest';
$userName = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Guest';
?>

<html>
    <head>
        <title>RESTAURANT</title>
        <link rel="stylesheet" type="text/css" href="styles.css">
    </head>
    <body>
        <div class="container">
            <h1>Welcome to Restaurant</h1>
            <h4>"A taste you will remember"</h4>
            <br>

            <?php if ($loggedIn): ?>
                <h3>Welcome, <?php echo ucfirst($userType) . ' ' . ucfirst($userName); ?>!</h3>
                <?php
                include "koneksi.php";
                $query = "SELECT * FROM popular_menus LIMIT 1";
                $result = mysqli_query($koneksi, $query);
                
                if (mysqli_num_rows($result) > 0) {
                    $row = mysqli_fetch_assoc($result);
                    echo "<div class='menu-info'>";
                    echo "<h2>Try Our Currently Most Popular Dish:</h2>";
                    echo "<p><strong>Menu Name:</strong> " . $row['menu_name'] . "</p>";
                    echo "<p><strong>Ordered:</strong> " . $row['order_count'] . " times</p>";
                    echo "<p><strong>With The Average Rating of:</strong> " . $row['avg_rating'] . "</p>";
                    echo "</div>";
                } else {
                    echo "<p>No reviews available to determine the most popular item.</p>";
                }
                ?>
                
                <div class="form-container">
                    <?php if ($userType == 'employee'): ?>
                        <form action="orders.php">
                            <input type="submit" value="Check the Orders">
                        </form>
                        <form action="ingredients.php">
                            <input type="submit" value="Check the Ingredients">
                        </form>
                        <form action="menu_form.php">
                            <input type="submit" value="Check Current Menu">
                        </form>
                        <form action="customer.php">
                            <input type="submit" value="List of Customers">
                        </form>
                        <form action="profile.php">
                            <input type="submit" value="See Your Profile">
                        </form>
                    <?php elseif ($userType == 'customer'): ?>
                        <form action="menu.php">
                            <input type="submit" value="Browse our Menu">
                        </form>
                        <form action="order_history.php">
                            <input type="submit" value="Check Order History">
                        </form>
                        <form action="review.php">
                            <input type="submit" value="See Reviews">
                        </form>
                        <form action="profile.php">
                            <input type="submit" value="See Your Profile">
                        </form>
                    <?php elseif ($userType == 'owner'): ?>
                        <form action="employee.php">
                            <input type="submit" value="List of Employees">
                        </form>
                        <form action="customer.php">
                            <input type="submit" value="List of Customers">
                        </form>
                        <form action="orders.php">
                            <input type="submit" value="Check the Orders">
                        </form>
                        <form action="ingredients.php">
                            <input type="submit" value="Check the Ingredients">
                        </form>
                        <form action="menu_form.php">
                            <input type="submit" value="Check Current Menu">
                        </form>
                        <form action="review.php">
                            <input type="submit" value="See Reviews">
                        </form>
                    <?php endif; ?>

                    <form action="logout.php">
                        <input type="submit" value="Logout">
                    </form>
                </div>
            <?php else: ?>
                <form action="login.php">
                    <input type="submit" value="Login">
                </form>
            <?php endif; ?>
        </div>
    </body>
</html>
