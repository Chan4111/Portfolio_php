<?php
include 'db.php';
$about = mysqli_query($conn, "SELECT * FROM about LIMIT 1");
$data = mysqli_fetch_assoc($about);
?>

<h2><?php echo $data['name']; ?></h2>
<p><?php echo $data['bio']; ?></p>
<img src="../assets/uploads/<?php echo $data['profile_image']; ?>" class="rounded-circle" width="150" alt="Profile">