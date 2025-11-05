<?php

if (isset($_POST['login-submit'])) {
    require 'dbconnect.inc.php';

    $mailuid = $_POST['username'];
    $password = $_POST['password'];
    if(empty($mailuid) || empty($password)) {
        header("Location: ../login.php?error=emptyfields");
        exit();
    }
    else {
        $sql = "SELECT * FROM users WHERE uidUsers=? OR emailUsers=?;";
        $stmt = mysqli_stmt_init($conn);
        if (!mysqli_stmt_prepare($stmt, $sql)) {
            header("Location: ../login.php?error=sqlerror");
            exit();
        }
        else {
            mysqli_stmt_bind_param($stmt, "ss", $mailuid, $mailuid);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            if ($row = mysqli_fetch_assoc($result)) {
                if ($row['pwdUsers'] != $password) {
                    header("Location: ../login.php?error=wrongpassword&uid=".$mailuid);
                    exit();
                }
                else if ($row['pwdUsers'] == $password) {
                    session_start();
                    if ($row['admin'] == true){
                        $_SESSION['userID'] = $row['idUsers'];
                        $_SESSION['userUID'] = $row['uidUsers'];
                        $_SESSION['role'] = 'admin';
                        header("Location: /AutoTradex/admin/admin_h.php");
                        exit();

                    }
                    else {
                    $_SESSION['userID'] = $row['idUsers'];
                    $_SESSION['userUID'] = $row['uidUsers'];
                    $_SESSION['role'] = 'user';
                    header("Location: /AutoTradex/homepage/home.php");
                    exit();
                }
            }
            else {
                header("Location: ../login.php?error=nouser");
                exit();
            }
        }
    }
}
}
else {
    header("Location: ../login.php");
    exit();
}
?>
