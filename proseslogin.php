<?php
include "koneksi.php";

$email = $_POST['email'];
$password = $_POST['password'];

if ($email === 'kelompok9@basdat.com' && $password === '12345') {
    session_start();
    $_SESSION['logged_in'] = true;
    $_SESSION['email'] = $email;
    $_SESSION['user_type'] = 'owner';
    $_SESSION['user_name'] = 'Kelompok 9';

    header("Location: index.php");
    exit;
} else {

$query_customer = mysqli_query($koneksi, "SELECT * FROM customers WHERE email = '$email' AND password = '$password'");
$query_customer_count = mysqli_num_rows($query_customer);

if ($query_customer_count > 0) {
    $user = mysqli_fetch_assoc($query_customer);
    session_start();
    $_SESSION['logged_in'] = true;
    $_SESSION['email'] = $email;
    $_SESSION['customer_id'] = $user['customer_id'];
    $_SESSION['user_type'] = 'customer';
    $_SESSION['user_name'] = $user['name'];

    header("Location: index.php");
    exit;

} else {
    $query_employee = mysqli_query($koneksi, "SELECT * FROM employees WHERE email = '$email' AND password = '$password'");
    $query_employee_count = mysqli_num_rows($query_employee);

    if ($query_employee_count > 0) {
        $user = mysqli_fetch_assoc($query_employee);
        session_start();
        $_SESSION['logged_in'] = true;
        $_SESSION['email'] = $email;
        $_SESSION['employee_id'] = $user['employee_id'];
        $_SESSION['user_type'] = 'employee';
        $_SESSION['user_name'] = $user['name'];

        header("Location: index.php");
        exit;
    } else {
        echo "<script>
            alert('Sorry, your email or password is incorrect.');
            document.location='login.php';
        </script>";
    }
}
}
?>
