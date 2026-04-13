<?php
session_start();
include "koneksi.php"; 

$loggedIn = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
$userType = isset($_SESSION['user_type']) ? $_SESSION['user_type'] : 'guest';
$userName = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Guest';
$customer_id = isset($_SESSION['customer_id']) ? $_SESSION['customer_id'] : null;
?>

<html>
    <head>
        <title>RESTAURANT</title>
        <link rel="stylesheet" type="text/css" href="styles.css">
        <script type="text/javascript">
            function toggleQuantityInput(menu_id) {
                var checkbox = document.querySelector(`input[name="menu_ids[]"][value="${menu_id}"]`);
                var quantityInput = document.querySelector(`input[name="quantity[${menu_id}]"]`);
                if (checkbox.checked) {
                    quantityInput.disabled = false;
                } else {
                    quantityInput.disabled = true;
                    quantityInput.value = 0;
                }
                toggleOrderButton();
            }

            function toggleOrderButton() {
                var checkboxes = document.querySelectorAll('input[name="menu_ids[]"]');
                var orderButton = document.getElementById('orderButton');
                var isAnyChecked = false;
                checkboxes.forEach(function(checkbox) {
                    if (checkbox.checked) {
                        isAnyChecked = true;
                    }
                });
                if (isAnyChecked) {
                    orderButton.disabled = false;
                } else {
                    orderButton.disabled = true;
                }
            }

            window.onload = function() {
                var allQuantityInputs = document.querySelectorAll('input[name^="quantity"]');
                allQuantityInputs.forEach(function(input) {
                    input.disabled = true;
                });
            }
        </script>
    </head>
    <body>
        <h1 align="center">LIST OF OUR MENU</h1>
        <form action="order.php" method="post">
            <table border="1" align="center">
                <tr>
                    <th>NO</th>
                    <th>NAME</th>
                    <th>DESCRIPTION</th>
                    <th>CATEGORY</th>
                    <th>PRICE</th>
                    <th>STOCK</th>
                    <th>AVG RATING</th>
                    <th>QUANTITY</th>
                    <th>PUT TO CART</th>
                </tr>

                <?php
                $query = "SELECT * FROM menu_with_avg_rating ORDER BY category ASC";
                $result = mysqli_query($koneksi, $query);

                if (mysqli_num_rows($result) > 0) {
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($result)) {
                        $menu_id = $row['menu_id'];
                        $menu_name = $row['menu_name'];
                        $description = $row['description'];
                        $category = $row['category'];
                        $price = $row['price'];
                        $stock = $row['stock_amount'];
                        $avg_rating = $row['avg_rating'];
                        $checkboxDisabled = ($stock == 0) ? 'disabled' : '';
                        $quantityValue = '0';

                        echo "<tr>
                            <td>{$no}</td>
                            <td>{$menu_name}</td>
                            <td>{$description}</td>
                            <td>{$category}</td>
                            <td>{$price}</td>
                            <td>{$stock}</td>
                            <td>{$avg_rating}</td> <!-- Display the average rating -->
                            <td>
                                <input type='number' name='quantity[{$menu_id}]' min='1' max='{$stock}' value='{$quantityValue}' disabled> <!-- Disabled by default -->
                            </td>
                            <td align='center'>
                                <input type='checkbox' name='menu_ids[]' value='{$menu_id}' onclick='toggleQuantityInput({$menu_id})' {$checkboxDisabled}>
                            </td>
                        </tr>";
                        $no++;
                    }
                } else {
                    echo '<tr><td colspan="9">No menu items available</td></tr>';
                }
                ?>

            </table>
            <br>
            <center>
            <label for="payment_method">Payment Method:</label>
            <select align = 'center' name="payment_method" required>
                <option value="Cash">Cash</option>
                <option value="Credit Card">Credit Card</option>
                <option value="Digital Wallet">Digital Wallet</option>
            </select><br><br>
                <input type="submit" value="Place Order" id="orderButton" disabled>
            </center>
        </form>

        <form action="index.php" align="center">
            <input type="submit" value="Go Back">
        </form>

    </body>
</html>
