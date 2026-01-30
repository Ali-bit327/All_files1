<?php
//images+file
$images_name = $_FILES['images']['name'];
$temporary_name = $_FILES['images']['tmp_name'];
if (move_uploaded_file($temporary_name, "uploads/" . $images_name)) {
    echo "<script>
    alert('Images Uploaded Successfully');
    window.location.herf= 'index.php';
    </script>";
}
