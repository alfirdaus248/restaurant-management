<?php
include "koneksi.php";
$ingredient_id = $_POST['ingredient_id'];
$ingredient_name = $_POST['ingredient_name'];
$description = $_POST['description'];
$unit_of_measure = $_POST['unit_of_measure'];
$price_per_unit = $_POST['price_per_unit'];
$stock = $_POST['stock'];
$description = mysqli_real_escape_string($koneksi, $description);


$query = mysqli_query($koneksi, "UPDATE ingredients 
                                  SET ingredient_name = '$ingredient_name', 
                                      description = '$description', 
                                      unit_of_measure = '$unit_of_measure', 
                                      price_per_unit = '$price_per_unit', 
                                      stock = '$stock' 
                                  WHERE ingredient_id = '$ingredient_id'");

if ($query) {
    ?>
    <script>
        alert("Update data success!");
        window.location.href = "ingredients.php";
    </script>
    <?php
} else {
    echo "Error updating ingredient: " . mysqli_error($koneksi);
}
?>
