<?php
require_once 'connection.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autotradex</title>
    <style>
        .option {
            display: inline-block;
            padding: 10px 20px;
            margin: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            cursor: pointer;
        }

        .option:hover {
            background-color: #eee;
        }
    </style>
</head>
<body>
    <h1>Autotradex</h1>
    <p>What would you like to do?</p>
    <a href="sell_car.php" class="option">Sell Car</a>
    <a href="rent_car.php" class="option">Rent a Car</a>
    <a href="repair_car.php" class="option">Repair Car</a>

    <?php
    $conn = null;
    ?>
</body>
</html>
