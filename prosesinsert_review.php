<?php
include "koneksi.php";
session_start();
$customer_id = $_SESSION['customer_id'];
$menu_id = $_POST['menu_id'];
$rating = $_POST['rating'];
$comments = mysqli_real_escape_string($koneksi, $_POST['comments']);
$query = mysqli_query($koneksi, "INSERT INTO reviews (customer_id, menu_id, rating, comments) 
                                VALUES ('$customer_id', '$menu_id', '$rating', '$comments')");
header("Location: review.php");
exit;
?>