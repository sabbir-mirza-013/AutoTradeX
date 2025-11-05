<?php
    require 'dbconnect.inc.php';

if (isset($_GET['vehicle_id'])){
    $id=$_GET['vehicle_id'];
    $sql="DELETE FROM `vehicle` WHERE `vehicle_id`='$id'";
    $delete= mysqli_query($conn,$sql);
    if($delete){
        header('location:admin_h.php');
    }
    
}
$query = "SELECT * FROM vehicle";
$result = mysqli_query($conn,$query);
?>