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
    <title>All Queries</title>
    <link rel="stylesheet" href="./css/empcss.css">
</head>
<body>
    <div class="main-content">
        <div class="wrapper">
            <h1 style="text-align:center">Customer Queries</h1>
            <a href="./query-application.php" class="btn-emp" style="float:right;">Add Query</a>
            <br><br><br>
            <a href="../home.php" class="btn-emp" style="float:left;">Go Home</a>
            <br><br><br>
            <form action="" method="POST">
                <table class="tbl-full text-center" style="background-color: #d2cdcd; color: black;">
                    <tr>
                        <th style="text-align:center">Query No</th>
                        <th style="text-align:center">Customer ID</th>
                        <th style="text-align:center">Name</th>
                        <th style="text-align:center">Queries</th>
                        <th style="text-align:center">Responses</th>
                    </tr>

                    <tr>
                    <?php
                        $count=1;
                        while($row=mysqli_fetch_assoc($result))
                        {
                            $reply=$row['reply'];
                    ?>
                        <td><?php echo $count++;?></td>
                        <td><?php echo $row['cust_id'];?></td>
                        <td><?php echo $row['name'];?></td>
                        <td><?php echo $row['queries'];?></td>
                        <td>
                            <?php
                                if (is_null($reply) || empty($reply)) {
                                    echo "No response from admin";
                                } else {
                                    echo $reply;
                                } 
                            ?>
                            </td>
                        
                        
                    </tr>
                    <?php
                        }
                    ?>
                
                </table>
            </form>
        </div>
    </div>
    
</body>
</html>