<?php
include "koneksi.php";

$ingredient_id = $_GET['ingredient_id'];
$query = mysqli_query($koneksi, "SELECT unit_of_measure FROM ingredients WHERE ingredient_id = '$ingredient_id'");
$ingredient = mysqli_fetch_assoc($query);

echo json_encode($ingredient);
?>
