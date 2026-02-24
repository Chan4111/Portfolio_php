<?php
include '../db.php';

$id = intval($_GET['id']);

$result = mysqli_query($conn, "SELECT certificate, marksheet FROM education WHERE id=$id");
$data = mysqli_fetch_assoc($result);

if ($data) {
    if (!empty($data['certificate'])) {
        $file = "../assets/uploads/" . $data['certificate'];
        if (file_exists($file)) unlink($file);
    }
    if (!empty($data['marksheet'])) {
        $file = "../assets/uploads/" . $data['marksheet'];
        if (file_exists($file)) unlink($file);
    }

    mysqli_query($conn, "DELETE FROM education WHERE id=$id");
    echo "<p style='color:green; font-weight:bold;'>Your information is deleted successfully!</p>";
} else {
    echo "<p style='color:red; font-weight:bold;'>No data found to delete.</p>";
}
?>