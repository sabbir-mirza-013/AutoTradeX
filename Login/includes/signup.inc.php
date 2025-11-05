<?php
if (isset($_POST['signup-submit'])) {
    require 'dbconnect.inc.php';

    $username = $_POST['uid'];
    $email = $_POST['mail'];
    $password = $_POST['pwd'];
    $passwordRepeat = $_POST['pwd-repeat'];

    if(empty($username)|| empty($email) || empty( $password)|| empty($passwordRepeat)){
        header("Location: ../signup.php?error= emptyfields&uid=".$username."&mail=".$email );
        exit();

    }
    else if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        header("Location: ../signup.php?error= invalidmail&mail=".$email);
        exit();

    }

    else if ($password !== $passwordRepeat ){
        header("Location: ../signup.php?error=passwordcheck&uid=".$username."&mail=" .$email);
        exit();

    }
    else {
        $sql = "select uidUsers from users where uidUsers=?";
        $stmt = mysqli_stmt_init($conn);
        if (!mysqli_stmt_prepare($stmt,$sql)) {
            header("Location: ../signup.php?error=sqlerror");
            exit();
        }
        else{
            mysqli_stmt_bind_param($stmt,"s", $username);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);
            $resultCheck = mysqli_stmt_num_rows($stmt);
            if ($resultCheck>0) {
                header("Location: ../signup.php?error=usertaken&mail=".$email);
                exit();

            }
            else{
                $sql = "insert into users (uidUsers, emailUsers,pwdUsers) value (?,?,?)";
                $stmt = mysqli_stmt_init($conn);
                if (!mysqli_stmt_prepare($stmt,$sql)) {
                    header("Location: ../signup.php?error=sqlerror");
                    exit();
                }
                else {
                    $hashedpwd = password_hash($password, PASSWORD_DEFAULT);
                    echo $username ;
                    echo $email ;

                    mysqli_stmt_bind_param($stmt,"sss", $username, $email, $password);
                    mysqli_stmt_execute($stmt);
                    header("Location: ../signup.php?signup= success");
                    exit();
                }

            }
        }

    }
    mysqli_stmt_close($stmt);
    mysqli_close($conn);

}
else{
    header("Location: ../signup.php?error=notreg");
     exit();

}