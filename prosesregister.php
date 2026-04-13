<?php
include "koneksi.php";
$name = $_POST['name'];
$email = $_POST['email'];
$phone_number = $_POST['phone_number'];
$address = $_POST['address'];
$password = $_POST['password'];
$query = mysqli_query($koneksi, "INSERT INTO customers (name, email, phone_number, address, password) 
                                 VALUES ('$name', '$email', '$phone_number', '$address', '$password')");

if ($query) {
    echo "<script>alert('Account successfully created!'); window.location.href='login.php';</script>";
} else {
    echo "<script>alert('Error creating account. Please try again.'); window.location.href='login.php';</script>";
}
?>
