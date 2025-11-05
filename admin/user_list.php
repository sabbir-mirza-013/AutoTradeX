<?php 
function createUserList(array $row) { 
    $userType = $row['admin'] ? 'Admin' : 'User';
    ?>
    <tr>
        <td><?= $row['idUsers'] ?></td>
        <td><?= $row['uidUsers'] ?></td>
        <td><?= $row['emailUsers'] ?></td>
        <td><?= $userType?></td>
    </tr>
 
<?php } 
function getUsersInfo($conn) {
    $sql = "SELECT * FROM users";  // Modify query to match your car table structure
    $stmt = mysqli_stmt_init($conn);
    if (!mysqli_stmt_prepare($stmt, $sql)) {
      echo "Error fetching Users";  // Handle error gracefully (e.g., display error message)
      return false;  // Indicate error
    }
  
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
  
    $users = [];  // Array to store car data
    while ($row = mysqli_fetch_assoc($result)) {
      $users[] = $row;  // Add each car data row to the array
    }
  
    mysqli_stmt_close($stmt);
    return $users;  // Return array of car information
  }

  require 'dbconnect.inc.php';
                
$users = getUsersInfo($conn);

if ($users === false) {
  echo "Error fetching user data";  // Handle error gracefully
  exit();  // Terminate script execution on error
}

echo "<table>";  // Wrap cards in a row class for responsive layout
echo "<tr>";
echo "<th>User Id</th>";
echo "<th>User Name</th>";
echo "<th>Email Address</th>";
echo "<th>Role</th>";
echo "</tr>";
foreach ($users as $user) {
  createUserList($user);
}

echo "</table>";

?>