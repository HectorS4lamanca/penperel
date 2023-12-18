<!--  a  -->

<!-- <?php
function sum_of_numbers($num1, $num2, $num3) {
    $sum = $num1 + $num2 + $num3;
    return $sum;
}
$result = sum_of_numbers(10, 20, 30);

echo "The sum is: " . $result;

?> -->


<!--  aa  -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Area Calculation</title>
</head>
<body>
    <h2>Calculate Area</h2>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        Length: <input type="text" name="length"><br>
        Width: <input type="text" name="width"><br>
        <input type="submit" value="Calculate Area">
    </form>
</body>
</html>

<?php

function calculateArea($length, $width) {
    $area = $length * $width;
    return $area;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $length = $_POST["length"];
    $width = $_POST["width"];

    $areaResult = calculateArea($length, $width);

    echo "<br><br>";
    echo "The area of the object with length $length and width $width is: $areaResult";
}

?>



<!-- cokies  -->


function processInput($booleanValue, $stringValue, $intValue) {
    if ($booleanValue) {
        return "The boolean is true. String: $stringValue, Integer: $intValue";
    } else {
        return "The boolean is false. String: $stringValue, Integer: $intValue";
    }
}

// Example usage:
$bool = true;
$str = "Hello";
$int = 42;

$output = processInput($bool, $str, $int);
echo $output;







<?php

// Array of animal names
$animalNames = array("Lion", "Elephant", "Giraffe", "Tiger", "Monkey", "Penguin", "Kangaroo", "Dolphin");

// Displaying three animal names using a loop
for ($i = 0; $i < 3; $i++) {
    echo $animalNames[$i] . "<br>";
}

?>






