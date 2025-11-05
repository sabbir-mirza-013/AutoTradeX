
<?php include("partials\menu.php"); ?>

    <!--main body-->
    
    <div class="main-content">
        <div class="wrapper">
            <h1 style="text-align:center">Autotradex Employees</h1>
            <br>
            <a href="add-employee.php" class="btn-emp" style="float:right;">Add Employee</a>
            <form action="searchemp.php" method="GET">
                <div class="input-group mb-3">
                    <input type="text" name="search" value="<?php if(isset($_GET["search"])){echo $_GET["search"]; }?>" class="form-control" placeholder="Search Employee">
                    <button type="submit" class="btn-search">Search</button>
                </div>
            </form>
            <br><br>
            <table class="tbl-full text-center" style="background-color: #333; color: white;">
                <tr>
                    <th style="text-align:center">Employee No</th>
                    <th style="text-align:center">Empployee_ID</th>
                    <th style="text-align:center">Full name</th>
                    <th style="text-align:center">Email</th>
                    <th style="text-align:center">Designation</th>
                    <th style="text-align:center">Phone no</th>
                    <th style="text-align:center">Outlet</th>
                    <th style="text-align:center">Action</th>
                </tr>

                <tr>
                <?php
                    $count=1;
                    while($row=mysqli_fetch_assoc($result))
                    {
                ?>
                    <td><?php echo $count++;?></td>
                    <td><?php echo $row['Employee_ID'];?></td>
                    <td><?php echo $row['Name'];?></td>
                    <td><?php echo $row['Email'];?></td>
                    <td><?php echo $row['Designation'];?></td>
                    <td><?php echo $row['Phone_No'];?></td>
                    <td><?php echo $row['Outlet'];?></td>
                    <td>
                        <button class='btn'><a href="empupdate.php?updateid=<?php echo $row['Employee_ID'];?>">UPDATE</a></button>
                        <button class='btn-primary'><a href="empdelete.php?Employee_ID=<?php echo $row['Employee_ID'];?>">DELETE</a></button>
                    </td>
                </tr>
                <?php
                    }
                ?>
            
            </table>

        </div>
    </div>
    
