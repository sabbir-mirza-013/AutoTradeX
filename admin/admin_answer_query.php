<?php
require ('./qconnection.php');
$query = "SELECT * FROM customer_query";
$result = mysqli_query($conn,$query);
?>
<!DOCTYPE h/tml>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Queries</title>
    <link rel="stylesheet" href="css/stylecss.css">
</head>
<body>
    <div class="main-content">
        <div class="wrapper">
            <h1 style="text-align:center">Customer Queries</h1>
            <br><br>
            <form action="" method="POST">
                <table class="tbl-full text-center" style="background-color: #d2cdcd; color: black;">
                    <tr>
                        <th style="text-align:center">Query No</th>
                        <th style="text-align:center">Customer ID</th>
                        <th style="text-align:center">Name</th>
                        <th style="text-align:center">Queries</th>
                        <th style="text-align:center">Reply</th>
                        <th style="text-align:center">Action</th>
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
                                echo "Not replied yet";
                                } else {
                                    echo $reply;
                                }  
                            ?>
                        </td>
                        <td>
                            <button class='btn-primary'><a href="deleteq.php?cust_id=<?php echo $row['cust_id'];?>">DELETE</a></button>
                            <br><br>
                            <button class='btn'><a href="reply.php?updateid=<?php echo $row['cust_id'];?>">Reply</a></button>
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