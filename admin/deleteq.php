<?php
require ('qconnection.php');
if (isset($_GET['cust_id'])){
    $id=$_GET['cust_id'];
    $sql="DELETE FROM `customer_query` WHERE `cust_id`='$id'";
    $delete= mysqli_query($conn,$sql);
    if($delete){
        header('location:admin_answer_query.php');
    }
    
}
$query = "SELECT * FROM customer_query";
$result = mysqli_query($conn,$query);
?>