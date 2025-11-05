<?php

// Include the connection file (assuming it's named connection.php)
$conn = mysqli_connect("localhost", "root", "", "autotradex");
if (!$conn) {
  die("Connection failed ");
}

// Prepare and execute a query to fetch vehicle information
$sql = "SELECT * FROM vehicle"; // Adjust column names if needed
$result = mysqli_query($conn, $sql);

?>

<div class="main-content">
  <div class="wrapper">
    <h1 class="heading">Autotradex Vehicle</h1>
    <h4 class="subheading">Rent your desired car from Autotradex</h4>
    <br><br>
    <table class="vehicle-table">
      <thead>
        <tr>
          <th class="table-header">Vehicle ID</th>
          <th class="table-header">Model</th>
          <th class="table-header">Make</th>
          <th class="table-header">Model Year</th>
          <th class="table-header">Engine Power</th>
          <th class="table-header">Mileage</th>
          <th class="table-header">Capacity</th>
          <th class="table-header">Image</th>
          <th class="table-header">Model Detail</th>
          <th class="table-header">Rent Rate</th>
          <th class="table-header">Action</th>
        </tr>
      </thead>
      <tbody>

        <?php
        while ($row = mysqli_fetch_assoc($result)) {
          echo "<tr>";
          echo "  <td>" . $row['vehicle_id'] . "</td>";
          echo "  <td>" . $row['model'] . "</td>";
          echo "  <td>" . $row['make'] . "</td>";
          echo "  <td>" . $row['model_year'] . "</td>";
          echo "  <td>" . $row['engine_power'] . "</td>";
          echo "  <td>" . $row['mileage'] . "</td>";
          echo "  <td>" . $row['capacity'] . "</td>";
          $fullPath = "images/".$row['image_src'];
          echo" <td><img src='$fullPath' alt='car_image'></td>";
          echo "  <td>" . $row['model_detail'] . "</td>";
          echo "  <td>" . $row['rent_rate'] . "</td>";

          // Add a table cell for the button (fixed the missing closing quotation mark)
          echo "  <td><a href='payment.php' class='rent-btn'>rent_now</a></td>";

          echo "</tr>";
        }

        mysqli_free_result($result);
        ?>

      </tbody>
    </table>
  </div>
</div>

<style>
  .main-content {
    width: 80%;
    margin: 0 auto; /* Centers the content horizontally */
    padding: 20px;
    background-color: #f2f2f2; /* Light gray background */
  }

  .wrapper {
    border: 1px solid #ccc; /* Adds a border around the content area */
    padding: 20px;
    border-radius: 5px; /* Rounded corners for a softer look */
  }

  .heading {
    text-align: center;
    font-size: 2em; /* Increase heading font size */
    margin-bottom: 10px;
  }

  .subheading {
    text-align: center;
    font-size: 1.2em; /* Slightly smaller font for subheading */
    margin-bottom: 20px;
  }

  .vehicle-table {
    width: 100%; /* Ensures table fills the container */
    border-collapse: collapse; /* Removes spacing between table cells */
  }

  .table-header,
  .table-data {
    text-align: center;
    padding: 10px; /* Add padding for better readability */
    border: 1px solid #ddd; /* Adds borders to table cells */
  }

  .table-header {
    background-color: #eee; /* Light gray background for headers */
    font-weight: bold; /* Bold text for headers */
  }

  .rent-btn {
    background-color: #4CAF50; /* Green */
    border: none;
  }
