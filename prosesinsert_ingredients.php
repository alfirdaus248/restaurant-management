<?php
include "koneksi.php";
$ingredient_name = $_POST['ingredient_name'];
$description = $_POST['description'];
$unit_of_measure = $_POST['unit_of_measure'];
$price_per_unit = $_POST['price_per_unit'];
$stock = $_POST['stock'];
$description = mysqli_real_escape_string($koneksi, $description);
$query = mysqli_query ($koneksi, "insert into ingredients (ingredient_name, description, unit_of_measure, price_per_unit, stock) values ('$ingredient_name', '$description', '$unit_of_measure', '$price_per_unit', '$stock')");
header ("location:ingredients.php");
?>