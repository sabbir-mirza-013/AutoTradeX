<?php 
function createCard(array $row) { ?>
    
    <div class="cards_item">
      <div class="card">
        <div class="card-info-title"> ID: <?= $row['vehicle_id'] ?></div>
        <div class="card_image"><img src="/AutoTradex/<?= $row['img_src'] ?>"></div>
        <div class="card_content">
            <h2 class="card_title"><?= $row['model'] ?> <?= $row["model_detail"] ?></h2>
            <div class="card-info">
                <div class="card-info-item"><span>Year</span> <span class="result"><?= $row['model_year'] ?></span></div>
                <div class="card-info-item"><span>Made in</span> <span class="result"><?= $row['make'] ?></span></div>
                <div class="card-info-item"><span>Engine</span> <span class="result"><?= $row['engine_power'] ?></span></div>
                <div class="card-info-item"><span>Condition</span> <span class="result"><?= $row['condition'] ?></span></div>
                <div class="card-info-item"><span>Mileage</span> <span class="result"><?= $row['mileage'] ?></span></div>
                <div class="card-info-item"><span>Capacity</span> <span class="result"><?= $row['capacity'] ?></span></div>
            </div>
          <div class="card-footer">Price: <?= $row['price'] ?></div>
        </div>
        <button class='btn-primary'><a href="delete.php?vehicle_id=<?php echo $row['vehicle_id'];?>">DELETE</a></button>
      </div>
    </div>


<?php } 
function getCarsInfo($conn) {
    $sql = "SELECT * FROM vehicle";  // Modify query to match your car table structure
    $stmt = mysqli_stmt_init($conn);
    if (!mysqli_stmt_prepare($stmt, $sql)) {
      echo "Error fetching cars";  // Handle error gracefully (e.g., display error message)
      return false;  // Indicate error
    }
  
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
  
    $cars = [];  // Array to store car data
    while ($row = mysqli_fetch_assoc($result)) {
      $cars[] = $row;  // Add each car data row to the array
    }

    mysqli_stmt_close($stmt);
    return $cars;  // Return array of car information
  }

  require 'dbconnect.inc.php';
                
$cars = getCarsInfo($conn);

if ($cars === false) {
  echo "Error fetching car data";  // Handle error gracefully
  exit();  // Terminate script execution on error
}

echo "<div class='cards'>";  // Wrap cards in a row class for responsive layout

foreach ($cars as $car) {
  createCard($car);
}

echo "</div>";

?>


<?php

  if (isset($_GET['delete_car'])) {
    $car_id = $_GET['delete_car'];

    $sql = "DELETE FROM vehicle WHERE id = ?";
    $stmt = mysqli_stmt_init($conn);
    if (!mysqli_stmt_prepare($stmt, $sql)) {
      echo "Error deleting car";
      exit();
    }

    mysqli_stmt_bind_param($stmt, "i", $car_id);  // Bind car ID as integer
    mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    // Handle successful deletion (optional)
    echo "<p style='color:green'>Car deleted successfully!</p>";
  }

?>

