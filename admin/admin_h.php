<?php
session_start();

// Check if user is logged in and has an active session with admin role
if (!isset($_SESSION['userID']) || $_SESSION['role'] !== 'admin') {
  header("Location: /AutoTradex/homepage/home.php?error=notadmin");  // Redirect to login with error message
  exit();
}
$selectedLink = "";  // Variable to store the clicked link (optional)

if (isset($_GET['link'])) {  // Check if link parameter is present in URL
  $selectedLink = $_GET['link'];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="style.css">

</head>
<body>
    <div class="sidebar-container">
        <div class="sidebar-logo">
            AutoTradex
        </div>
        <div class="sidebar-links">
            <ul>
                <a href="?link=cars">Cars</a>
                <a href="?link=addcar">Add New Cars</a>
                <a href="?link=user">User</a>
                <a href="?link=employee">Employee</a>
                <a href="?link=query">Query</a>
            </ul>
            <ul>
                <li><a href="logout.inc.php">Logout</a></li>
            </ul>
        </div>
    </div>
    <div class="content-container">
        <div class="content-title">
            <?php
                if ($selectedLink === "cars") {
                    echo "<h1>Cars</h1>";
                    echo "<p>Here you can manage cars.</p>";
                } else if($selectedLink === "addcar"){
                    echo "<h1>Add new Car</h1>";
                } else if ($selectedLink === "employee") {
                    echo "<h1>Employee</h1>";
                    echo "<p>Here you can manage Employee.</p>";
                } else if ($selectedLink === "user") {
                    echo "<h1>Users</h1>";
                    echo "<p>Here you can manage users.</p>";
                } else if ($selectedLink === "query") {
                    echo "<h1>Reply the querys</h1>";
                } else {
                    echo "<h1>Dashboard</h1>";
                }
            ?>
        </div>
        <div class="content-items">
            <?php
                require 'dbconnect.inc.php';
                if ($selectedLink === "cars") {
                    require 'vehicle_list.php';

                } else if($selectedLink === "addcar"){
                    require 'add_car.php';
                
                } else if ($selectedLink === "employee") {
                    require 'index.php';
                    
                } else if ($selectedLink === "user") {
                    require 'user_list.php';
                } else if ($selectedLink === "query") {
                    require 'admin_answer_query.php';
                } else {
                    echo "<h2>Dashboard</h2>";
                }
            ?>

        </div>

    </div>
</body>
</html>




