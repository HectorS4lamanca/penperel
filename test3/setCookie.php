<?php
setcookie("user", "Azfar", time() + 60, "/");

echo '<script>alert("Cookie set!");</script>';
echo "<a href='index.php'>Home Page</a>"
?>
