<?php

require_once 'connection.php';

// Handle form submission (optional)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Validate and process user data (implement validation logic here)
  $name = mysqli_real_escape_string($conn, htmlspecialchars($_POST['name'])); // Sanitize user input with escaping
  $nid = mysqli_real_escape_string($conn, htmlspecialchars($_POST['nid'])); // Sanitize user input with escaping
  $email = mysqli_real_escape_string($conn, htmlspecialchars($_POST['email'])); // Sanitize user input with escaping
  $phone = mysqli_real_escape_string($conn, htmlspecialchars($_POST['phone'])); // Sanitize user input with escaping
  $location = mysqli_real_escape_string($conn, htmlspecialchars($_POST['location'])); // Sanitize user input with escaping
  $car_model = mysqli_real_escape_string($conn, htmlspecialchars($_POST['car_model'])); // Sanitize user input with escaping
  $car_year = htmlspecialchars($_POST['car_year']); // Sanitize user input (number)
  $description = mysqli_real_escape_string($conn, htmlspecialchars($_POST['description'])); // Sanitize user input with escaping
  $asking_price = htmlspecialchars($_POST['asking_price']); // Sanitize user input (number)

  // Handle photo uploads (complex topic, implement logic here)
  $photos = $_FILES['photos']; // Access uploaded photos

  try {
    // Prepare the SQL query with string concatenation (not recommended)
    $sql = "INSERT INTO customer_takes_service (Name, NID_number, Email, phn_number, Address, car_model, car_year, description, ask_price, photos) 
            VALUES ('$name', '$nid', '$email', '$phone', '$location', '$car_model', '$car_year', '$description', '$asking_price', '$photos')"; 

    // Execute the query (caution: vulnerable to SQL injection)
    if (mysqli_query($conn, $sql)) {
      echo "<p>Thank you for submitting your car rental information!</p>";
    } else {
      echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }

    // Clear the form after successful submission (optional)
    // unset($_POST);
  } catch(Exception $e) {
    echo "Error: " . $e->getMessage();
  }
}

// Code to display customer data from the table (optional)

$sql = "SELECT * FROM customer_takes_service"; // Replace with specific columns if needed
$result = mysqli_query($conn, $sql);

// ... (Process and display customer data using a loop like before)
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autotradex - Rent Your Car</title>
</head>
<body>
    <h1>Sell Your Car</h1>
    <p>Fill out the form to list your car .</p>

    <?php
        // Handle form submission (optional)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Validate and process user data (implement validation logic here)
            $name = htmlspecialchars($_POST['name']); // Sanitize user input
            $nid = htmlspecialchars($_POST['nid']); // Sanitize user input
            $email = htmlspecialchars($_POST['email']); // Sanitize user input
            $phone = htmlspecialchars($_POST['phone']); // Sanitize user input
            $location = htmlspecialchars($_POST['location']); // Sanitize user input
            $car_model = htmlspecialchars($_POST['car_model']); // Sanitize user input
            $car_year = htmlspecialchars($_POST['car_year']); // Sanitize user input
            $description = htmlspecialchars($_POST['description']); // Sanitize user input
            $asking_price = htmlspecialchars($_POST['asking_price']); // Sanitize user input
            // Handle photo uploads (complex topic, implement logic here)

            // (Optional) Store data in a database or send it to your system
            echo "<p>Thank you for submitting your car rental information!</p>";

            // Clear the form after successful submission (optional)
            // unset($_POST);
        }
    ?>

    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST" enctype="multipart/form-data">
        <label for="name">Your Name:</label>
        <input type="text" name="name" id="name" required><br><br>

        <label for="nid">NID Number:</label>
        <input type="text" name="nid" id="nid" required><br><br>

        <label for="email">Email Address:</label>
        <input type="email" name="email" id="email" required><br><br>

        <label for="phone">Phone Number:</label>
        <input type="tel" name="phone" id="phone" required><br><br>

        <label for="location">Your Location:</label>
        <input type="text" name="location" id="location" required><br><br>

        <label for="car_model">Car Model:</label>
        <input type="text" name="car_model" id="car_model" required><br><br>

        <label for="car_year">Car Year:</label>
        <input type="number" name="car_year" id="car_year" min="2000" required><br><br>

        <label for="description">Description:</label>
        <textarea name="description" id="description" rows="5" required></textarea><br><br>

        <label for="asking_price">Asking Price (per day):</label>
        <input type="number" name="asking_price" id="asking_price" min="1" required><br><br>

        <label for="photos">Car Photos (multiple allowed):</label>
        <input type="file" name="photos[]" id="photos" multiple accept="image/*"><br><br>

        <button type="submit">Submit Car Rental Information</button>
    </form>

</body>
</html>

