<?php include("partials/menu.php"); ?>
    <div class="wrapped">
        <h1 style="text-align:center">Add Employee</h1>
        <form action="" method="POST">
            <table class="tbl-30">
                <tr>
                    <td>Name:</td>
                    <td>
                        <input type="text" name="name" placeholder="Enter employee name" required>
                    </td>
                </tr>
                <tr>
                    <td>Email:</td>
                    <td>
                        <input type="email" name="email" placeholder="Enter employee email" required>
                    </td>
                </tr>
                <tr>
                    <td>Designation:</td>
                    <td>
                        <input type="text" name="designation" placeholder="Enter employee job type" required>
                    </td>
                </tr>
                <tr>
                    <td>Phone no:</td>
                    <td>
                        <input type="tel" name="phone_no" placeholder="Enter employee phone no" required>
                    </td>
                </tr>
                <tr>
                    <td>Outlet:</td>
                    <td>
                        <input type="text" name="outlet" placeholder="Enter outlet" required>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="submit" name="submit" value="Add Employee" class="btn">
                    </td>
                </tr>

            </table>
        </form>
    </div>

    <?php
        if(isset($_POST["submit"]))
        {
            //form
            $name= $_POST["name"];
            $email= $_POST["email"];
            $designation= $_POST["designation"];
            $phone_no= $_POST["phone_no"];
            $outlet= $_POST["outlet"];
            //sql
            $sql = "INSERT INTO employee SET
                name='$name',
                email='$email',
                designation='$designation',
                phone_no='$phone_no',
                outlet='$outlet'
                ";
        
        $res = mysqli_query($conn,$sql) or die(mysqli_connect_error());
        if($res==True){
            header('location:index.php');
        }else{
            echo "Failed";
        }
    }
    ?>
