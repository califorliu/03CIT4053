<?php
session_start();
include "db.php";
if (isset($_POST["f_name"])) {

    $username = $_POST["username"];
    $f_name = $_POST["f_name"];
    $l_name = $_POST["l_name"];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $repassword = $_POST['repassword'];
    $mobile = $_POST['mobile'];
    $address = $_POST['address'];
    $name = "/^[a-zA-Z ]+$/";
    $emailValidation = "/^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9]+(\.[a-z]{2,4})$/";
    $number = "/^[0-9]+$/";

    if (empty($username) || empty($password) || empty($repassword)) {
        echo '<script type="text/javascript">
        $(document).ready(function(){
        swal({
            icon: "error",
            title: "PLease Fill required fields..!",
            text: "username and password at least",
        })
        });</script>';
        exit();
    } else {
        if (!empty($f_name) && !preg_match($name, $f_name)) {
            echo '<script type="text/javascript">
            $(document).ready(function(){
            swal({
                icon: "error",
                title: "this name \"' . $f_name . '\" is not valid..!",
            })
            });</script>';
            exit();
        }
        if (!empty($l_name) && !preg_match($name, $l_name)) {
            echo '<script type="text/javascript">
            $(document).ready(function(){
            swal({
                icon: "error",
                title: "this name \"' . $l_name . '\" is not valid..!",
            })
            });</script>';
            exit();
        }
        if (!empty($email) && !preg_match($emailValidation, $email)) {
            echo '<script type="text/javascript">
        $(document).ready(function(){
        swal({
            icon: "error",
            title: "this email \"' . $email . '\" is not valid..!",
        })
        });</script>';
            exit();
        }
        if (strlen($password) < 6 || strlen($repassword) < 6) {
            echo '<script type="text/javascript">
            $(document).ready(function(){
            swal({
                icon: "error",
                title: "Password is weak",
                text: "password length should be between 6 - 20 characters",
            })
            });</script>';
            exit();
        }
        if (strlen($password) >20 || strlen($repassword) > 20) {
            echo '<script type="text/javascript">
            $(document).ready(function(){
            swal({
                icon: "error",
                title: "Password is too long",
                text: "password length should be between 6 - 20 characters",
            })
            });</script>';
            exit();
        }
        if ($password != $repassword) {
            echo '<script type="text/javascript">
        $(document).ready(function(){
        swal({
            icon: "error",
            title: "Password is not same",
        })
        });</script>';
        }
        if (!empty($mobile) && !preg_match($number, $mobile)) {
            echo '<script type="text/javascript">
        $(document).ready(function(){
        swal({
            icon: "error",
            title: "Mobile number \"' . $mobile . '\" is not valid",
        })
        });</script>';
            exit();
        }
        if (!empty($mobile) && !(strlen($mobile) == 8)) {
            echo '<script type="text/javascript">
            $(document).ready(function(){
            swal({
                icon: "error",
                title: "mobile number must be 8 digits",
            })
            });</script>';
            exit();
        }
        //existing username in our database
        $sql = "SELECT 'uid' FROM user_info WHERE username = '$username' LIMIT 1";
        $check_query = mysqli_query($con, $sql);
        $count_username = mysqli_num_rows($check_query);
        if ($count_username > 0) {
            echo '<script type="text/javascript">
            $(document).ready(function(){
            swal({
                icon: "error",
                title: "This username is existing, try another",
            })
            });</script>';
            exit();
        } else {
            $salt = md5(rand());
            $hashedpassword = md5($password . $salt);
            $sql = "INSERT INTO `user_info` 
		(`uid`, `username`,`first_name`, `last_name`, `email`, 
		`password`,`salt`, `phone`, `address`) 
		VALUES (NULL, '$username','$f_name', '$l_name', '$email', 
		'$hashedpassword','$salt', '$mobile', '$address')";
            if (mysqli_query($con, $sql)) {
                $_SESSION["uid"] = mysqli_insert_id($con);
                $_SESSION["name"] = $username;
                echo "register_success";
                echo "<script> location.href='store.php?c=1'; </script>";
                exit;
            }
        }
    }

}



?>