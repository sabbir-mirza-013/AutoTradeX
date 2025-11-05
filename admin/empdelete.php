<?php
require ('connection.php');
$query = "SELECT * FROM employee";
$result = mysqli_query($conn,$query);

if (isset($_GET['Employee_ID'])){
    $id=$_GET['Employee_ID'];
    $sql= "DELETE FROM employee WHERE Employee_ID=$id";
    $result1= mysqli_query($conn,$sql);
    if($result1){
        header('location:index.php');
        
    }
}
?>