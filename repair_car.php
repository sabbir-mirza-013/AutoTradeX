<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autotradex - Repair Car</title>
    <style>
        .contact-box {
            display: inline-block;
            width: 30%;
            margin: 10px;
            padding: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            text-align: center;
        }
    </style>
</head>
<body>
    <h1>Our Repair Experts</h1>
    <p>Get your car fixed by our experienced technicians!</p>

    <?php
        // Define separate variables for each technician's information
        $name1 = "John Doe";
        $mobile1 = "(555) 555-1234";
        $email1 = "john.doe@autotradex.com";
        $outlet1 = "Main Street";
        $experience1 = "10 Years";

        $name2 = "Jane Smith";
        $mobile2 = "(555) 555-5678";
        $email2 = "jane.smith@autotradex.com";
        $outlet2 = "West Avenue";
        $experience2 = "8 Years";

        $name3 = "Michael Lee";
        $mobile3 = "(555) 555-9012";
        $email3 = "michael.lee@autotradex.com";
        $outlet3 = "South Boulevard";
        $experience3 = "5 Years";
    ?>

    <div class="contact-box">
        <h2><?php echo $name1; ?></h2>
        <p>Mobile: <?php echo $mobile1; ?></p>
        <p>Email: <?php echo $email1; ?></p>
        <p>Outlet: <?php echo $outlet1; ?></p>
        <p>Experience: <?php echo $experience1; ?></p>
    </div>

    <div class="contact-box">
        <h2><?php echo $name2; ?></h2>
        <p>Mobile: <?php echo $mobile2; ?></p>
        <p>Email: <?php echo $email2; ?></p>
        <p>Outlet: <?php echo $outlet2; ?></p>
        <p>Experience: <?php echo $experience2; ?></p>
    </div>

    <div class="contact-box">
        <h2><?php echo $name3; ?></h2>
        <p>Mobile: <?php echo $mobile3; ?></p>
        <p>Email: <?php echo $email3; ?></p>
        <p>Outlet: <?php echo $outlet3; ?></p>
        <p>Experience: <?php echo $experience3; ?></p>
    </div>

</body>
</html>
