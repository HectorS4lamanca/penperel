<!--  b  -->


<!-- <?php

$myArray = array(
    'name' => 'azfar',
    'jantina' => 'lelaki',
    'age' => 20,
    'city' => 'Perlis',
    'country' => 'Malaysia',
);

foreach ($myArray as $key => $value) {
    echo "$key: $value<br>";
}

?> -->





<!--  bb  -->

<?php

$tableData = array(
    array('Item 1', 'Book', 'Car', 'Food','Home'),
    array('Item 2', 'People', 'Animal'),
);

echo '<html>
    <head>
        <title>Array to HTML Table</title>
    </head>
    <body>
        <table border="1">';
foreach ($tableData as $row) {
    echo '<tr>';
    foreach ($row as $value) {
        echo '<td>' . $value . '</td>';
    }
    echo '</tr>';
}
echo '</table>
    </body>
</html>';

?>