<?php
include "koneksi.php";

$review_id = $_POST['review_id'];
$menu_id = $_POST['menu_id'];
$rating = $_POST['rating'];
$comments = $_POST['comments'];
$comments = mysqli_real_escape_string($koneksi, $comments);

$query = mysqli_query($koneksi, "UPDATE reviews 
                                  SET menu_id = '$menu_id', 
                                      rating = '$rating', 
                                      comments = '$comments', 
                                      review_date = NOW() 
                                  WHERE review_id = '$review_id'");

if ($query) {
    ?>
    <script>
        alert("Update data success!");
        window.location.href = "review.php";
    </script>
    <?php
} else {
    echo "Error updating review: " . mysqli_error($koneksi);
}
?>
