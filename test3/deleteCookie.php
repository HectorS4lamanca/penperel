<?php
setcookie("user", "", time() - 3600, "/");
echo "<script>alert('Cookie Deleted');</script>";
header("Location: index.php");
?>
