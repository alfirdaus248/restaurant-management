<?php
include "koneksi.php";
$name = $_POST['name'];
$email = $_POST['email'];
$phone_number = $_POST['phone_number'];
$role = $_POST['role'];
$password = $_POST['password'];
$query = mysqli_query ($koneksi, "insert into employees (name, email, phone_number, role, password) values ('$name', '$email', '$phone_number', '$role', '$password')");
header ("location:employee.php");
?>