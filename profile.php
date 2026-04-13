<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

$userType = $_SESSION['user_type'];
$userId = ($userType === 'customer') ? $_SESSION['customer_id'] : $_SESSION['employee_id'];

if ($userType === 'customer') {
    $query = mysqli_query($koneksi, "SELECT * FROM customers WHERE customer_id = '$userId'");
    $userData = mysqli_fetch_assoc($query);
} else {
    $query = mysqli_query($koneksi, "SELECT * FROM employees WHERE employee_id = '$userId'");
    $userData = mysqli_fetch_assoc($query);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($koneksi, $_POST['name']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $phoneNumber = mysqli_real_escape_string($koneksi, $_POST['phone_number']);
    $address = isset($_POST['address']) ? mysqli_real_escape_string($koneksi, $_POST['address']) : null;
    $role = isset($_POST['role']) ? mysqli_real_escape_string($koneksi, $_POST['role']) : null;
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    if ($userType === 'customer') {
        $updateQuery = "UPDATE customers SET name = '$name', email = '$email', 
                        phone_number = '$phoneNumber', address = '$address', password = '$password' WHERE customer_id = '$userId'";
    } else {
        $updateQuery = "UPDATE employees SET name = '$name', email = '$email', 
                        phone_number = '$phoneNumber', role = '$role', password = '$password' WHERE employee_id = '$userId'";
    }

    if (mysqli_query($koneksi, $updateQuery)) {
        // Using JavaScript to show the success message and then redirect
        echo "<script>
                alert('Profile updated successfully!');
                window.location.href = 'profile.php';
              </script>";
        exit;
    } else {
        echo "<script>alert('Failed to update profile.');</script>";
    }
}
?>

<html>
<head>
    <title>RESTAURANT</title>
    <link rel="stylesheet" type="text/css" href="styles.css">
</head>
<body>
    <h1 align="center">Your Profile</h1>

    <form method="POST" align="center">
        <label for="name">Name:</label>
        <input type="text" name="name" value="<?php echo $userData['name']; ?>" required><br><br>

        <label for="email">Email:</label>
        <input type="email" name="email" value="<?php echo $userData['email']; ?>" required><br><br>

        <label for="phone_number">Phone Number:</label>
        <input type="text" name="phone_number" value="<?php echo $userData['phone_number']; ?>"><br><br>

        <?php if ($userType === 'customer'): ?>
            <label for="address">Address:</label>
            <input type="text" name="address" value="<?php echo $userData['address']; ?>" required><br><br>
        <?php else: ?>
            <label for="role">Role:</label>
            <input type="text" name="role" value="<?php echo $userData['role']; ?>" readonly="readonly" required><br><br>
        <?php endif; ?>

        <label for="password">Password:</label>
        <input type="text" name="password" value="<?php echo $userData['password']; ?>" required><br><br>

        <input type="submit" value="Save Changes">
    </form>
    <br>
    <form action="index.php" align="center">
        <input type="submit" value="Go Back" style="padding:14px;">
    </form>
</body>
</html>
