<?php
if (isset($_COOKIE["user"])) {
    echo "Welcome, " . $_COOKIE["user"];
    echo "<p><a href='deleteCookie.php'>Delete This Cookie</a></p>";
} else {
    echo "Cookie not set";
    echo "<p><a href='setCookie.php'>Add Cookie</a></p>";
}
?>
