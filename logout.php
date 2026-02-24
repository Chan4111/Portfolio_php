<?php
session_start();        // Session start karo
session_unset();        // Sab session variables clear karo
session_destroy();      // Session destroy karo
header("Location: /portfolio/login.php");  // Login page pe redirect
exit();
?>