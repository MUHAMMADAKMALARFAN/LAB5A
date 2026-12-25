<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 5a Q3</title>
</head>
<body>
    <?php
    // function to calculate area of a rectangle
    function calculateArea($width, $height)
    {
        $area = $width * $height;
        return $area;
    }

    $width = 4;
    $height = 2;
    $result = calculateArea($width, $height);

    echo "<h4>The area of a rectangle with a width of $width and a height of $height is $result</h4>";
    ?>
</body>
</html>
