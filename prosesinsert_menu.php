<?php
include "koneksi.php";
$menu_name = $_POST['menu_name'];
$description = $_POST['description'];
$category = $_POST['category'];
$description = mysqli_real_escape_string($koneksi, $description);
$query = mysqli_query ($koneksi, "insert into menus (menu_name, description, category) values ('$menu_name', '$description', '$category')");
header ("location:menu_form.php");
?>