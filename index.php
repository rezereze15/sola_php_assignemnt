<?php

$student_id = "2024-1030034";
$studentName = "Vincent Sola";
$course = "BSIT";
$yearLevel = "2nd Year";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Student Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1><?php echo "Welcome, $studentName!"; ?></h1>

    <h1>PHP Introduction Assignment</h1>
    <p>This page is generated using PHP.</p>

    <h2>Student Information</h2>
    <p>Id: <?php echo $student_id; ?></p>
    <p>Name: <?php echo $studentName; ?></p>
    <p>Course: <?php echo $course; ?></p>
    <p>Year Level: <?php echo $yearLevel; ?></p>
</body>
</html>
