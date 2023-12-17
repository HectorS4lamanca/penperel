<?php
session_start();

    if($_SERVER["REQUEST_METHOD"] == "POST"){

        $name = $_POST["name"];
        $email = $_POST["email"];
        $password = $_POST["password"];
        $date = $_POST["date"];
        $select = $_POST["select"];
        $checkbox = $_POST["checkbox"];
        $radio = $_POST["radio"];

        if (empty($name) || empty($email) || empty($password) || empty($date) || empty($select) || empty($radio)) {

            $_SESSION["error"] = "Please Fill All The Details";

        } elseif (strlen($password) < 6 ) {

            $_SESSION["error"] = "Password must be more that 6 character";

        } else {

            $_SESSION["name"] = $name;
            $_SESSION["email"] = $email;
            $_SESSION["password"] = $password;
            $_SESSION["date"] = $date;
            $_SESSION["select"] = $select;
            $_SESSION["checkbox"] = $checkbox;
            $_SESSION["radio"] = $radio;

            header("Location: link.php");
            exit();

        }

    } 

    header("Location: index.php");
    exit();

?>