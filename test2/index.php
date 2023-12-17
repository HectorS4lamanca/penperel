<?php
session_start();

if (isset($_SESSION["error"])) {
    echo "<script>alert('({$_SESSION["error"]})');</script>";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register User</title>
    <link rel="stylesheet" href="css/stai.css">
</head>

<body class="body">

    <header class="header">
        <h2>HUMMING SDN BHD</h2>
    </header>

    <form class="form-container" action="registerprocess.php" method="post">

        <label class="form-label">Name:</label>
        <input type="text" class="form-input" id="name" name="name"><br><br>

        <label class="form-label">Email:</label>
        <input type="email" class="form-input" id="email" name="email"><br><br>

        <label class="form-label">Password:</label>
        <input type="password" class="form-input" id="password" name="password"><br><br>

        <label class="form-label">Birthday:</label>
        <input type="date" class="form-input" id="date" name="date"><br><br>

        <label class="form-label">State:</label>
        <select class="form-input" id="select" name="select">
            <option value="perlis">Perlis</option>
            <option value="kedah">Kedah</option>
            <option value="perak">Perak</option>
        </select><br><br>

        <label class="form-label">Membership:</label>
        <input type="checkbox" class="form-checkbox" id="checkbox" name="checkbox">Member?<br><br>

        <label class="form-label">Gender:</label>
        <input type="radio" class="form-radio" id="radio1" name="radio" value="male">Male
        <input type="radio" class="form-radio" id="radio2" name="radio" value="female">Female<br><br>

        <input type="submit" class="form-button" value="Submit">
        <input type="reset" class="form-button" value="Reset"><br>

    </form>

</body>

</html>
