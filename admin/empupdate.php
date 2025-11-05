<?php
require ('connection.php');

$id = $_GET['updateid']; // Get employee ID from URL

// Fetch employee data based on ID
$sql_fetch = "SELECT * FROM employee WHERE Employee_ID = '$id'";
$result_fetch = mysqli_query($conn, $sql_fetch);

if (mysqli_num_rows($result_fetch) > 0) {
    $row = mysqli_fetch_assoc($result_fetch);
    $name = $row['Name'];
    $email = $row['Email'];
    $designation = $row['Designation'];
    $phone_no = $row['Phone_No'];
    $outlet = $row['Outlet'];
    } else {
        echo "Employee not found!";
        exit();
        }

if (isset($_POST["submit"])) {

    $name = $_POST["name"];
    $email = $_POST["email"];
    $designation = $_POST["designation"];
    $phone_no = $_POST["phone_no"];
    $outlet = $_POST["outlet"];
    $sql = "UPDATE employee SET Name='$name', Email='$email', Designation='$designation', Phone_No='$phone_no', Outlet='$outlet' WHERE Employee_ID = '$id'";
    $res = mysqli_query($conn, $sql);
    if ($res) {
        header('location:index.php');
    } else {
        echo "Failed to update employee.";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
  <title>Update Employee</title>
</head>
<body>
  <h2>Update Employee Details</h2>
  <form method="POST">
    <label for="name">Name:</label>
    <input type="text" name="name" value="<?php echo $name; ?>" required><br><br>
    <label for="email">Email:</label>
    <input type="email" name="email" value="<?php echo $email; ?>" required><br><br>
    <label for="designation">Designation:</label>
    <input type="text" name="designation" value="<?php echo $designation; ?>" required><br><br>
    <label for="phone_no">Phone No:</label>
    <input type="tel" name="phone_no" value="<?php echo $phone_no; ?>" required><br><br>
    <label for="outlet">Outlet:</label>
    <input type="text" name="outlet" value="<?php echo $outlet; ?>" required><br><br>
    <button type="submit" name="submit">Update</button>
  </form>
</body>
</html>
