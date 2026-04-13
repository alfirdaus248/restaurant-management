<?php
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $employee_id = $_POST['employee_id'];
    $new_role = $_POST['new_role'];

    $query = "UPDATE employees SET role = '$new_role' WHERE employee_id = '$employee_id'";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>
            alert('Role updated successfully!');
            window.location.href = 'employee.php'; // redirect back to the employee list page
        </script>";
    } else {
        echo "<script>
            alert('Failed to update role.');
            window.location.href = 'employee.php'; // redirect back to the employee list page
        </script>";
    }
}
?>
