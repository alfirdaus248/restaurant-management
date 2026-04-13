<?php
include "koneksi.php";
$review_id = $_GET['review_id'];
$delete = mysqli_query ($koneksi, "delete from reviews where review_id = '$review_id'");
?>
<script>
    alert ("Data successfully deleted");
    document.location = "review.php";
</script>