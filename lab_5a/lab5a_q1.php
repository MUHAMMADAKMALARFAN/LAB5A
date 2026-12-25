<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 5a Q1</title>
</head>
<body>
    <?php
    // change these to your own details
    $name = "MUHAMMAD AKMAL ARFAN BIN NIZAM";
    $matric = "CI250141";
    $course = "BIC21203:PEMBANGUNAN WEB";
    $year = "1 2026/2027";
    $address = "33, JALAN PULAI RIA 16, BANDAR BARU KANGKAR PULAI";
    ?>

    <table border="1">
        <tr>
            <td>Name</td>
            <td><?php echo $name; ?></td>
        </tr>
        <tr>
            <td>Matric number</td>
            <td><?php echo $matric; ?></td>
        </tr>
        <tr>
            <td>Course</td>
            <td><?php echo $course; ?></td>
        </tr>
        <tr>
            <td>Year of study</td>
            <td><?php echo $year; ?></td>
        </tr>
        <tr>
            <td>Address</td>
            <td><?php echo $address; ?></td>
        </tr>
    </table>
</body>
</html>
