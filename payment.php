


<!DOCTYPE html>
<html lang ="en">
  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>payment</title>
    <link rel="stylesheet" href="pstyle.css">
 
  </head>
  <body>
    <div class="container">
      <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        <div class="row">
          <div class=column>
             <h3 class="title">Billing Address</h3>
             <div class="input-box">
                <span>Full Name:</span>
                <input type="text" name="full_name" required placeholder="Sabbir Mirza">
              </div>
              <div class="input-box">
                <span>Email:</span>
                <input type="email" name="email" required placeholder="example@example.com">
              </div>
              <div class="input-box">
                <span>Address:</span>
                <input type="text" name="address" required placeholder="Room - Street - locality">
              </div>
              <div class="input-box">
                <span>City:</span>
                <input type="text" name="city" required placeholder="Barishal">
              </div>
              <div class="flex">
                <div class="input-box">
                  <span>State:</span>
                  <input type="text" name="state" required placeholder="Barishal sadar">
                </div>
                <div class="input-box">
                  <span>Zip:</span>
                  <input type="number" name="zip" required placeholder="8200">
              </div>
            </div>
          </div> 
          <div class=column>
             <h3 class="title">Payment</h3>
             <div class="input-box">
                <span>Cards Accepted:</span>
                <img src="Images\download.jpeg" alt="" width=200 height=50 >
              </div>
              <div class="input-box">
                <span>Name On Card:</span>
                <input type="text" name="card_name" required placeholder="Sabbir Mirza">
              </div>
              <div class="input-box">
                <span>Credit Card Number:</span>
                <input type="number" name="card_number" required placeholder="1111 2222 3333 4444">
              </div>
              <div class="flex">
                <div class="input-box">
                  <span>CVV:</span>
                  <input type="Number" name="cvv" required placeholder="123">
                </div>
            </div>
          </div>   
        </div>     
        <button type="submit" class="btn" name="submit">Submit</button>
      </form>
    </div>





    <?php
    // Connect to the database
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "autotradex";
    # Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);
    # Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }


    if ($_SERVER["REQUEST_METHOD"] == "POST") {



      $vehicle_id = isset($_POST['vehicle_id']) ? $_POST['vehicle_id'] : '';
      $model = isset($_POST['model']) ? $_POST['model'] : '';
      $img_src = isset($_POST['img_src']) ? $_POST['img_src'] : '';




      $full_name = isset($_POST['full_name']) ? $_POST['full_name'] : '';
      $email = isset($_POST['email']) ? $_POST['email'] : '';
      $address = isset($_POST['address']) ? $_POST['address'] : '';
      $city = isset($_POST['city']) ? $_POST['city'] : '';
      $state = isset($_POST['state']) ? $_POST['state'] : '';
      $zip = isset($_POST['zip']) ? $_POST['zip'] : '';
      $card_name = isset($_POST['card_name']) ? $_POST['card_name'] : '';
      $card_number = isset($_POST['card_number']) ? $_POST['card_number'] : '';
      $cvv = isset($_POST['cvv']) ? $_POST['cvv'] : '';
      $vehicle_id = isset($_POST['vehicle_id']) ? $_POST['vehicle_id'] : '';


       
      if(isset($_POST['submit'])) {  
          // inserting payment data into payment table
          echo $vehicle_id;
          $sql = "INSERT INTO payment (name, email, card_name, card_number, cvv) VALUES ('$full_name', '$email', '$card_name', '$card_number', '$cvv')";
          $result = mysqli_query($conn, $sql);
          
          // inserting customer data into customer table

          $sql = "INSERT INTO customer (Name, Address, city, state, zip, Email) VALUES ('$full_name', '$address', '$city', '$state', '$zip', '$email')";
          $result = mysqli_query($conn, $sql);
          

  
          header("Location: congo.php");
          exit(); // Add exit after header to prevent further execution
          
        }     

    

    }

    
    ?>





  </body>
</html>