<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Car</title>
  <link rel="stylesheet" href="addcar.css"> </head>
<body>
  <form method="post" enctype="multipart/form-data">
    <div class="form-wrapper">
    <div class="form-group">
      <label for="model">Model:</label>
      <input type="text" id="model" name="model" required>
    </div>
    <div class="form-group">
      <label for="model_detail">Model Detail (e.g., trim level):</label>
      <input type="text" id="model_detail" name="model_detail" required>
    </div>
    <div class="form-group">
      <label for="model_year">Year:</label>
      <input type="number" id="model_year" name="model_year" min="2000" max="<?= date('Y') ?>" required>
    </div>
    <div class="form-group">
      <label for="make">Make:</label>
      <input type="text" id="make" name="make" required>
    </div>
    <div class="form-group">
      <label for="engine_power">Engine Power (HP):</label>
      <input type="number" id="engine_power" name="engine_power" min="0" required>
    </div>
    <div class="form-group">
      <label for="condition">Condition:</label>
      <select id="condition" name="condition" required>
        <option value="New">New</option>
        <option value="Used">Used</option>
      </select>
    </div>
    <div class="form-group">
      <label for="mileage">Mileage:</label>
      <input type="number" id="mileage" name="mileage" min="0" required>
    </div>
    <div class="form-group">
      <label for="capacity">Capacity (Seats):</label>
      <input type="number" id="capacity" name="capacity" min="1" required>
    </div>
    <div class="form-group">
      <label for="price">Price:</label>
      <input type="number" id="price" name="price" min="0" step="0.01" required>
    </div>
    <div class="form-group">
      <label for="img_src">Car Image:</label>
      <input type="file" id="img_src" name="img_src" required>
    </div>
    </div>
    <button type="submit" name="add_car">Add Car</button>
  </form>
</body>
</html>


<?php

  // require 'dbconnect.inc.php';

  if (isset($_POST['add_car'])) {
    // Validate and sanitize form data (omitted for brevity)
    $model = $_POST['model'];
    $model_detail = $_POST['model_detail'];
    $model_year = $_POST['model_year'];
    $make = $_POST['make'];
    $engine_power = $_POST['engine_power'];
    $condition = $_POST['condition'];
    $mileage = $_POST['mileage'];
    $capacity = $_POST['capacity'];
    $price = $_POST['price'];


    $image = $_FILES['img_src'];

    // Check for upload errors
    if ($image['error'] !== 0) {
        echo "<div class= \"status-box\">Error uploading image: " . $image['error'] ."</div>";
        exit;
    }

    // Validate image type
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
    $extension = pathinfo($image['name'], PATHINFO_EXTENSION);
    if (!in_array($extension, $allowed_extensions)) {
        echo "<div class= \"status-box\">Invalid image format. Only jpg, jpeg, png, and gif allowed.</div>";
        exit;
    }

    // Generate a unique filename
    $new_filename = uniqid() . "." . $extension;

    // Construct the target file path
    $target_file = "/AutoTradex/Images/" . $new_filename;
    $update_filename = "Images/". $new_filename;
    // Move the uploaded file to the target location
    if (move_uploaded_file($image['tmp_name'], $_SERVER['DOCUMENT_ROOT'] . $target_file)) {
        // Image uploaded successfully, update database

        // Your existing database insertion code...
    } else {
        echo "<div class= \"status-box\">Sorry, there was an error uploading your image.</div>";
    }

    require 'dbconnect.inc.php';
    // $sql = "INSERT INTO vehicle (model, make, model_year, engine_power, price, condition, mileage, capacity, img_src, model_detail) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $sql = "INSERT INTO `vehicle` (`vehicle_id`, `model`, `make`, `model_year`, `engine_power`, `price`, `condition`, `mileage`, `capacity`, `img_src`, `model_detail`) VALUES (NULL, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_stmt_init($conn);
    if (!mysqli_stmt_prepare($stmt, $sql)) {
      echo "Error adding car";
      exit();
    }

    mysqli_stmt_bind_param($stmt, "ssssssssss", $model, $make, $model_year, $engine_power, $price, $condition, $mileage, $capacity, $update_filename, $model_detail);

    mysqli_stmt_execute($stmt);

    echo "<div class= \"status-box success\">Car added successfully!</div>";
   
    //  $conn->close();
    mysqli_stmt_close($stmt);
    mysqli_close($conn);

   } 
  
  
?>