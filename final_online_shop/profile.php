<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-alpha1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-alpha1/dist/js/bootstrap.bundle.min.js">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js">
    <style>
        body {
            background: rgb(99, 39, 120)
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #BA68C8
        }

        .profile-button {
            background: rgb(99, 39, 120);
            box-shadow: none;
            border: none
        }

        .profile-button:hover {
            background: #682773
        }

        .profile-button:focus {
            background: #682773;
            box-shadow: none
        }

        .profile-button:active {
            background: #682773;
            box-shadow: none
        }

        .back:hover {
            color: #682773;
            cursor: pointer
        }

        .labels {
            font-size: 11px
        }

        .add-experience:hover {
            background: #BA68C8;
            color: #fff;
            cursor: pointer;
            border: solid 1px #BA68C8
        }
    </style>
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/sweetalert.min.js"></script>
</head>
<?php
include 'functions/db.php';
session_start();
$uid = $_SESSION["uid"];
$query = "SELECT * FROM user_info WHERE `uid`='$uid' LIMIT 1";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_array($result);
$username = $row["username"];
$email = $row["email"];
$first_name = $row["first_name"];
$last_name = $row["last_name"];
$phone = $row["phone"];
$address = $row["address"];

if (isset($_POST['update_profile'])) {
    $old_pass = $_POST['old_pass'];
    if ($old_pass == "") {
        echo '<script type="text/javascript">
                $(document).ready(function(){
                swal({
                    icon: "error",
                    title: "Please input current password",
                })
                });</script>';
    } else {
        $query = "SELECT * FROM user_info WHERE `uid`='$uid' LIMIT 1";
        $result = mysqli_query($con, $query);
        $row = mysqli_fetch_array($result);

        $new_pass = $_POST['new_pass'];
        $re_pass = $_POST['re_pass'];
        $email = $_POST["email"] ?: $row["email"];
        $first_name = $_POST["first_name"] ?: $row["first_name"];
        $last_name = $_POST["last_name"] ?: $row["last_name"];
        $phone = $_POST["phone"] ?: $row["phone"];
        $address = $_POST["address"] ?: $row["address"];
        $user_check_query = "SELECT * FROM user_info WHERE username='$username' LIMIT 1";
        $result = mysqli_query($con, $user_check_query);
        $user = mysqli_fetch_array($result);
        if ($user) {
            $hashedpassword = md5($old_pass . $user['salt']);
            $query = "SELECT * FROM user_info WHERE username='$username' AND `password`='$hashedpassword'";
            $results = mysqli_query($con, $query);
            if (mysqli_num_rows($results) == 1) {
                if ($new_pass == $re_pass){
                    if ($re_pass){
                        $pass = md5($re_pass . $user['salt']);
                        $update_pwd = mysqli_query($con, "UPDATE user_info set `password`='$pass' where username='$username'");
                    } 
                    $query = "UPDATE user_info set `first_name`='$first_name',`last_name`='$last_name',`phone`='$phone',`email`='$email', `address`='$address' WHERE username='$username'";
                    $update_detail = mysqli_query($con, $query);
                    // echo "<script>alert('Update Sucessfully'); </script>";
                    echo '<script type="text/javascript">
                    $(document).ready(function(){
                    swal({
                        icon: "success",
                        title: "Update Sucessfully",
                    })
                    });</script>';
                } else {
                    // echo "<script>alert('unmatch'); </script>";
                    echo '<script type="text/javascript">
                    $(document).ready(function(){
                    swal({
                        icon: "error",
                        title: "Your new password is not matched",
                    })
                    });</script>';
                }
            } else {
                // echo "<script>alert('Your old password is wrong'); </script>";
                echo '<script type="text/javascript">
                $(document).ready(function(){
                swal({
                    icon: "error",
                    title: "Your current password is wrong",
                })
                });</script>';
            }
        }
    }
    // header("location: profile.php");
}


?>

<body>

    <div class="container rounded bg-white mt-5 mb-5">
        <div class="row">
            <div class="col-md-3 border-right">
                <div class="d-flex flex-column align-items-center text-center p-3 py-5"><img class="rounded-circle mt-5"
                        width="150px"
                        src="https://st3.depositphotos.com/15648834/17930/v/600/depositphotos_179308454-stock-illustration-unknown-person-silhouette-glasses-profile.jpg"><span
                        class="font-weight-bold">
                        <?php echo "$username" ?>
                    </span><span class="text-black-50">
                        <?php echo "$email" ?>
                    </span><span>
                    </span></div>
            </div>

            <div class="col-md-5 border-right">
                <form method="post" action="profile.php">
                    <div class="p-3 py-5">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="text-right">Profile Settings</h4>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-6"><label class="labels">Name</label><input type="text"
                                    class="form-control" name="first_name" placeholder="first name"
                                    value="<?php echo "$first_name" ?>"></div>
                            <div class="col-md-6"><label class="labels">Surname</label><input type="text"
                                    name="last_name" class="form-control" value="<?php echo "$last_name" ?>"
                                    placeholder="last name"></div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-12"><label class="labels">Mobile Number</label><input type="text"
                                    name="phone" class="form-control" placeholder="enter phone number"
                                    value="<?php echo "$phone" ?>">
                            </div>
                            <div class="col-md-12"><label class="labels">Address</label><input type="text"
                                    name="address" class="form-control" placeholder="enter address"
                                    value="<?php echo "$address" ?>"></div>
                            <div class="col-md-12"><label class="labels">Email ID</label><input type="text" name="email"
                                    class="form-control" placeholder="enter email id" value="<?php echo "$email" ?>">
                            </div>
                            <div class="col-md-12"><label class="labels">Old Password</label><input type="password"
                                    name="old_pass" class="form-control" placeholder="************"></div>
                            <div class="col-md-12"><label class="labels">New Password</label><input type="password"
                                    name="new_pass" class="form-control" placeholder="New Password"></div>
                            <div class="col-md-12"><label class="labels">Confirm Password</label><input type="password"
                                    name="re_pass" class="form-control" placeholder="Confirm Password"></div>
                        </div>
                        <div class="mt-5 text-center"><button class="btn btn-primary pull-right" type="submit"
                                name="update_profile">Update Profile</button><a class="btn btn-secondary ml-3"
                                href="index.php" role="button">Back</a></div>
                    </div>
                </form>
            </div>

            <div class="col-md-4">
                <div class="p-3 py-5">
                    <div class="d-flex justify-content-between align-items-center experience"><span>Edit
                            Experience</span><span class="border px-3 p-1 add-experience"><i
                                class="fa fa-plus"></i>&nbsp;Experience</span></div><br>
                    <div class="col-md-12"><label class="labels">Experience in Designing</label><input type="text"
                            class="form-control" placeholder="experience" value=""></div> <br>
                    <div class="col-md-12"><label class="labels">Additional Details</label><input type="text"
                            class="form-control" placeholder="additional details" value=""></div>
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>

</body>



</html>