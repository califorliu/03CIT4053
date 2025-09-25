<?php
session_start();
include("./includes/db.php");

if (isset($_POST['re_password'])) {

  $username = $_SESSION['admin_name'];
  $old_pass = $_POST['old_pass'];
  $new_pass = $_POST['new_pass'];
  $re_pass = $_POST['re_pass'];
  $user_check_query = "SELECT * FROM user_info WHERE username='$username' LIMIT 1";
  $result = mysqli_query($con, $user_check_query);
  $user = mysqli_fetch_array($result);
  if ($user) {
    $hashedpassword = md5($old_pass . $user['salt']);
    $query = "SELECT * FROM user_info WHERE username='$username' AND `password`='$hashedpassword'";
    $results = mysqli_query($con, $query);
    if (mysqli_num_rows($results) == 1) {
      if ($new_pass == $re_pass) {
        $pass = md5($re_pass . $user['salt']);
        $update_pwd = mysqli_query($con, "UPDATE user_info set password='$pass' where username='$username'");
        echo "<script>alert('Update Sucessfully'); </script>";
      } else {
        echo "<script>alert('Your new and Retype Password is not match'); </script>";
      }
    } else {
      echo "<script>alert('Your old password is wrong'); </script>";
    }
  }
}

include "sidenav.php";
include "topheader.php";

?>
<!-- End Navbar -->
<div class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-8">
        <div class="card">
          <div class="card-header card-header-primary">
            <h4 class="card-title">Edit Profile</h4>
            <p class="card-category">Complete your profile</p>
          </div>
          <div class="card-body">
            <form method="post" action="profile.php">
              <div class="row">
                <div class="col-md-5">
                  <div class="form-group bmd-form-group">
                    <label class="bmd-label-floating">
                      <?php if (isset($_SESSION['admin_name'])): ?>   <?php echo $_SESSION['admin_name']; ?>
                      <?php endif ?>

                    </label>
                    <input type="text" class="form-control" disabled="">
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group bmd-form-group">
                    <label class="bmd-label-floating">enter old password</label>
                    <input type="text" class="form-control" name="old_pass" id="npwd">
                  </div>
                </div>


                <div class="col-md-4">
                  <div class="form-group bmd-form-group">
                    <label class="bmd-label-floating">Change Password Here</label>
                    <input type="text" class="form-control" name="new_pass" id="npwd">
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="form-group bmd-form-group">
                    <label class="bmd-label-floating">confirm Password Here</label>
                    <input type="text" class="form-control" name="re_pass" id="npwd">
                  </div>
                </div>

                <button class="btn btn-primary pull-right" type="submit" name="re_password">Update Profile</button>

                <div class="clearfix"></div>
            </form>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
<?php
include "footer.php";
?>