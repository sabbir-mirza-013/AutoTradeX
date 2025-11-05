<?php
require ('./queryconn.php');
$query = "SELECT * FROM customer_query";
$result = mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Query Application</title>
    <link rel="stylesheet" href="./css/qcss.css">
</head>
<body>
    <div class="container">
        <div class="box form-box">
            <h3 style="text-align:center">Please Submit the Application </h3>
            <h3 style="text-align:center">or, Contact Our Customer Care Hotline: 00000000</h3>
            <br>
            <form action="" method="POST">
                <div class="field input">
                    <label for="name">Name:</label>
                    <input type="text" name="name" required>
                </div>
                <div class="field input">
                    <label for="customer query">PLease Tell Us Your Concern</label>
                    <input type="text" name="customer_query" required>
                </div>
                <br>
                <div>
                <input type="submit" name="submit" value="SUBMIT" class="btn-primary">
                </div>
                <br>
            </form>
        
        </div>

    </div>
    <?php  
    if(isset($_POST["submit"])) { 
        //form
        $name= $_POST["name"];
        $question= $_POST["customer_query"];
        //sql
        $sql = "INSERT INTO customer_query(name,queries) VALUES ('$name','$question')";
    
    $res = mysqli_query($conn,$sql) or die(mysqli_connect_error());
    if($res==True){
        echo "Application submitted";
        header('location:all_queries.php');
    }else{
        echo "Failed";
    }
    }
    ?>

</body>
</html>


