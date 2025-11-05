<?php
require ('qconnection.php');
$id=$_GET['updateid'];
$sql_fetch = "SELECT `reply` FROM `customer_query` WHERE `cust_id` = '$id'";
  $result_fetch = mysqli_query($conn, $sql_fetch);

  if (mysqli_num_rows($result_fetch) > 0) {
    $row = mysqli_fetch_assoc($result_fetch);

    $designation = $row['reply'];
    
}

if (isset($_POST["submit"])) {
  $id=$_GET['updateid'];
  $reply = $_POST["reply"];
  $sql = "UPDATE customer_query SET reply='$reply' WHERE cust_id = '$id'";
  $res = mysqli_query($conn, $sql);
  if ($res) {
      header('location:admin_answer_query.php');
  } else {
      echo "Failed to update employee.";
  }
}

?>

<!DOCTYPE html>
<html>
<head>
  <title>Update Response</title>
</head>
<body>
  <h2>Update Query Page</h2>
  <form method="POST">
    <input type="text" name="reply" value="" required><br><br>
    <button type="submit" name="submit">Update</button>
  </form>
</body>
</html>
