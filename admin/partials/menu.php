<?php
require ('connection.php');
$query = "SELECT * FROM employee";
$result = mysqli_query($conn,$query);

?>

<html>
    <head>
        <title>Autotradex employee</title>
        <link rel="stylesheet" href="css/stylecss.css">
    </head>
    <body >
        <!--menu-->
        