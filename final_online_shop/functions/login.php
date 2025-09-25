<?php
include "db.php";
session_start();

#Login script is begin here
#If user given credential matches successfully with the data available in database then we will echo string login_success
#login_success string will go back to called Anonymous funtion $("#login").click() 

if (isset($_POST["username"]) && isset($_POST["password"])) {
    //return escaped string of username and password to prevent injection
    $username = mysqli_real_escape_string($con, $_POST['username']);
    $password = mysqli_real_escape_string($con, $_POST['password']);
    $user_check_query = "SELECT * FROM user_info WHERE username='$username' LIMIT 1";
    $result = mysqli_query($con, $user_check_query);
    $user = mysqli_fetch_array($result);
    if ($user) {
        $hashedpassword = md5($password . $user['salt']);
        $query = "SELECT * FROM user_info WHERE username='$username' AND `password`='$hashedpassword'";
        $results = mysqli_query($con, $query);
        if (mysqli_num_rows($results) == 1) {
            //if user is login from page we will send login_success
            $row = mysqli_fetch_array($results);
            $_SESSION["uid"] = $row["uid"];
            $_SESSION["name"] = $row["username"];
            $_SESSION["type"] = $row["type"];
            echo "login_success";
            if ($_SESSION["type"] == 0) {
                $_SESSION['admin_email'] = $row["email"];
                $_SESSION['admin_name'] = $row["username"];
                $_SESSION['success'] = "You are now logged in";
                echo "<script> location.href='../admin/'; </script>";
                exit;
            } else if ($_SESSION["type"] == 1) {
                $BackToMyPage = $_SERVER['HTTP_REFERER'];
                if (!isset($BackToMyPage)) {
                    header('Location: ' . $BackToMyPage);
                    echo "<script type='text/javascript'>
                    
                    </script>";
                } else {
                    echo "<script> location.href='index.php'; </script>";
                }
            }
            exit;
        } else {
            echo "<span style='color:red;'>Invalid Password</span>";
        }
    } else {
        echo "<span style='color:red;'>Please register before login..!</span>";
        exit();
    }
}

?>