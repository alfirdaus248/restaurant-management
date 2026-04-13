<?php
include "koneksi.php";
$menu_id = $_POST['menu_id'];
$menu_name = $_POST['menu_name'];
$description = $_POST['description'];
$category = $_POST['category'];
$description = mysqli_real_escape_string($koneksi, $description);

$query = mysqli_query($koneksi, "UPDATE menus 
                                  SET menu_name = '$menu_name', 
                                      description = '$description', 
                                      category = '$category'
                                  WHERE menu_id = '$menu_id'");

if ($query) {
    ?>
    <script>
        alert("Update data success!");
        window.location.href = "menu_form.php";
    </script>
    <?php
} else {
    echo "Error updating ingredient: " . mysqli_error($koneksi);
}
?>
