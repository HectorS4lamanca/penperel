<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View User Details</title>
    <link rel="stylesheet" href="css/stai.css">
</head>

    <body class="body"> 
            <?php
            session_start();

            if ($_SESSION["name"]) {

                echo "<h2 class='header'>User Details</h2>";
                echo "<table class='user-table'>";
                echo "<tr><th class='table-header'>Category</th><th class='table-header'>Details</th></tr>";
                echo "<tr><td class='table-cell'>Name</td><td class='table-cell'>{$_SESSION["name"]}</td></tr>";
                echo "<tr><td class='table-cell'>Email:</td><td class='table-cell'>{$_SESSION["email"]}</td></tr>";
                echo "<tr><td class='table-cell'>Password:</td><td class='table-cell'>{$_SESSION["password"]}</td></tr>";
                echo "<tr><td class='table-cell'>Birthday:</td><td class='table-cell'>{$_SESSION["date"]}</td></tr>";
                echo "<tr><td class='table-cell'>State:</td><td class='table-cell'>{$_SESSION["select"]}</td></tr>";
                echo "<tr><td class='table-cell'>Membership:</td><td class='table-cell'>{$_SESSION["checkbox"]}</td></tr>";
                echo "<tr><td class='table-cell'>Gender:</td><td class='table-cell'>{$_SESSION["radio"]}</td></tr>";
                echo "</table>";

                echo "<p class='form-button'><a href='index.php'>Back To Homepage</a></p>";

            } else {

                echo "<p >No Data Found</p>";

            }
            ?>
    </body>
</html>