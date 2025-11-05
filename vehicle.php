<!DOCTYPE html>
<html>
<head>
  <title>Car Showroom</title>
  <link rel="stylesheet" href="vstyle.css">
</head>
<body>

  <div class="header">
    <a href="homepage/home.php" class="home-btn">Home</a>
    <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
      <input type="text" name="search_query" placeholder="Enter model name">
      <button type="submit" name="search">Search</button>
      <button type="submit" name="available_cars">Available Cars</button>
    </form>
  </div>

  <div class="content">

<?php
// Connect to the database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "autotradex";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['search'])) {
        $search_query = $_POST['search_query'];
        $sql = "SELECT * FROM vehicle WHERE model ='$search_query'";
    } elseif (isset($_POST['available_cars'])) {
        $sql = "SELECT * FROM vehicle";
    }
 
    if(isset($_POST['view_description'])) {
        $vehicle_id = $_POST['vehicle_id'];  
        $sql = "SELECT * FROM vehicle WHERE Vehicle_ID = $vehicle_id";
    }

    $result = mysqli_query($conn, $sql); 

    if ($result->num_rows > 0) {
        // Output data of each row
        while($row = $result->fetch_assoc()) {
            // if(is_null($row["trans_id"])) {

                echo "<p>Name: " . $row["model"] . "</p>";
                echo "<p>Price: $" . $row["price"] . "</p>";
                echo "<img src='" . $row['img_src'] . "' style='width:200px;height:300px'/>";
                echo "<form method='post'>";
                echo "<input type='hidden' name='vehicle_id' value='" . $row["vehicle_id"] . "'>";
                echo "<button type='submit' name='view_description'>Description</button>";
                echo "</form>";
            // }
        }
    } else {
        echo "Please search again";
    }
}

if(isset($_POST['view_description'])) {
    // Process view description request
    $vehicle_id = $_POST['vehicle_id'];  
    $sql = "SELECT * FROM vehicle WHERE vehicle_id = $vehicle_id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Output vehicle description
        $row = $result->fetch_assoc();
        echo "<p> Name: " . $row["model"] . $row["model_detail"]. "</p>";
        echo "<p>Mileage: " . $row["mileage"] . "</p>";
        echo "<p>Capacity: " . $row["capacity"] . "</p>";
        echo "<p>Condition: " . $row["condition"] . "</p>";
        echo "<p>Model Year: " . $row["model_year"] . "</p>";
        echo "<p>Make: " . $row["make"] . "</p>";
        echo "<form method='post' action='payment.php'>";
        echo "<input type='hidden' name='vehicle_id' value='" . $row["vehicle_id"] . "'>";
        echo "<input type='hidden' name='model' value='" . $row["model"] . "'>";
        echo "<input type='hidden' name='img_src' value='" . $row["img_src"] . "'>";
        echo "<button type='submit' name='buy'>Buy</button>";
    } else {
        echo "Vehicle not found";
    }
}


$conn->close();
?>


  </div>

</body>
</html>
