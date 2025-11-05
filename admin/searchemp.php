<?php
require ('connection.php');

if (isset($_GET["search"])) {
  $filtervalues = $_GET["search"];
  $query = "SELECT * FROM employee 
  WHERE `Employee_ID` LIKE '%$filtervalues%' 
  OR `Name` LIKE '%$filtervalues%' 
  OR `Email` LIKE '%$filtervalues%' 
  OR `Designation` LIKE '%$filtervalues%' 
  OR `Phone_No` LIKE '%$filtervalues%' 
  OR `Outlet` LIKE '%$filtervalues%'"; 
  $result = mysqli_query($conn, $query);

  if ($result) {
    echo "<style>";
    echo "table, th, td {";
    echo "border: 1px solid black;";
    echo "border-collapse: collapse;";
    echo "padding: 5px;";
    echo "}";
    echo "</style>";
    echo "<table>";
    echo "<tr><th>Employee ID</th><th>Name</th><th>Email</th><th>Designation</th><th>Phone no</th><th>Outlet</th></tr>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr><td>" . $row['Employee_ID'] . "</td><td>" . $row['Name'] . "</td><td>" . $row['Email'] . "</td><td>" . $row['Designation'] . "</td><td>" . $row['Phone_No'] . "</td><td>" . $row['Outlet'] . "</td></tr>";
    }
    echo "</table>";
  } else {
    echo "No results found.";
  }
}

?>