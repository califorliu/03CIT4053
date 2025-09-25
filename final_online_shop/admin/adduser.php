<?php
session_start();
include("../functions/db.php");
include "sidenav.php";
include "topheader.php";
if (isset($_POST['btn_save'])) {
  $username = $_POST['username'];
  $first_name = $_POST['first_name'];
  $last_name = $_POST['last_name'];
  $email = $_POST['email'];
  $password = $_POST['password'];
  $mobile = $_POST['phone'];
  $address = $_POST['address'];
  $type = $_POST['type'];
  $salt = md5(rand());
  $hashedpassword = md5($password . $salt);
  mysqli_query($con, "insert into user_info(first_name, last_name,email,salt,password,phone,address,username,type) values ('$first_name','$last_name','$email','$salt','$hashedpassword','$mobile','$address','$username','$type')")
    or die("Query 1 is inncorrect........");
  mysqli_close($con);
}


?>
<!-- End Navbar -->
<div class="content">
  <div class="container-fluid">
    <!-- your content here -->
    <div class="col-md-12">
      <div class="card">
        <div class="card-header card-header-primary">
          <h4 class="card-title">Add User</h4>
          <p class="card-category">profile</p>
        </div>
        <div class="card-body">
          <form action="" method="post" name="form" enctype="multipart/form-data">
            <div class="row">

              <div class="col-md-3">
                <div class="form-group bmd-form-group">
                  <label class="bmd-label-floating">Username</label>
                  <input type="text" id="username" name="username" class="form-control" required>
                </div>
              </div>
              <div class="col-md-3">
                <div class="form-group bmd-form-group">
                  <label class="bmd-label-floating">First Name</label>
                  <input type="text" id="first_name" name="first_name" class="form-control">
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group bmd-form-group">
                  <label class="bmd-label-floating">Last Name</label>
                  <input type="text" name="last_name" id="last_name" class="form-control">
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-6">
                <div class="form-group bmd-form-group">
                  <label class="bmd-label-floating">Email</label>
                  <input type="email" name="email" id="email" class="form-control">
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group bmd-form-group">
                  <label class="bmd-label-floating">Password</label>
                  <input type="password" id="password" name="password" class="form-control" required>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-6">
                <div class="form-group bmd-form-group">
                  <label class="bmd-label-floating">phone number</label>
                  <input type="text" id="phone" name="phone" class="form-control">
                </div>
              </div>
              <div class="col-md-3">
                <div class="form-group bmd-form-group">
                  <label class="bmd-label-floating">Client</label>
                  <input type="radio" id="type" name="type" class="form-control" value="1" checked>
                </div>
              </div>
              <div class="col-md-3">
                <div class="form-group bmd-form-group">
                  <label class="bmd-label-floating">Admin</label>
                  <input type="radio" id="type" name="type" class="form-control" value="0">
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="form-group bmd-form-group">
                  <label class="bmd-label-floating">Address</label>
                  <input type="text" name="address" id="address" class="form-control">
                </div>
              </div>

            </div>

            <button type="submit" name="btn_save" id="btn_save" class="btn btn-primary pull-right">Add</button>

          </form>
        </div>
      </div>
    </div>
  </div>
</div>


<?php
include "footer.php";
?>