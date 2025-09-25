<?php
session_start();
include("../functions/db.php");
if (isset($_GET['action']) && $_GET['action'] != "" && $_GET['action'] == 'delete') {
  $user_id = $_GET['user_id'];

  /*this is delet quer*/
  mysqli_query($con, "delete from user_info where `uid`='$user_id'") or die("query is incorrect...");
}

include "sidenav.php";
include "topheader.php";
?>
<!-- End Navbar -->
<div class="content">
  <div class="container-fluid">
    <div class="col-md-14">
      <div class="card ">
        <div class="card-header card-header-primary">
          <h4 class="card-title">Manage User</h4>
        </div>
        <div class="card-body">
          <div class="table-responsive ps">
            <table class="table tablesorter table-hover" id="">
              <thead class=" text-primary">
                <tr>
                  <th>User id</th>
                  <th>Username</th>
                  <th>First_name</th>
                  <th>last_name</th>
                  <th>Email</th>
                  <th>Type</th>
                  <th>mobile</th>
                  <th>Address</th>
                  <th><a href="adduser.php" class="btn btn-success">Add New</a></th>
                </tr>
              </thead>
              <tbody>
                <?php
                $result = mysqli_query($con, "select `uid`,username,first_name,last_name, email, type,phone,address from user_info") or die("query 2 incorrect.......");

                while (
                    list($user_id, $username, $first_name, $last_name, $email, $type, $mobile, $address) =
                  mysqli_fetch_array($result)
                ) {
                  $type = $type == 0 ? 'admin' : 'client';
                  echo "<tr>
                        <td>$user_id</td>
                        <td>$username</td>
                        <td>$first_name</td>
                        <td>$last_name</td>
                        <td>$email</td>
                        <td>$type</td>
                        <td>$mobile</td>
                        <td>$address</td>";
                  echo "<td>
                     
                        <a class='btn btn-danger' href='manageuser.php?user_id=$user_id&action=delete'>Delete<div class='ripple-container'></div></a>
                        </td></tr>";
                }
                mysqli_close($con);
                ?>
              </tbody>
            </table>
            <div class="ps__rail-x" style="left: 0px; bottom: 0px;">
              <div class="ps__thumb-x" tabindex="0" style="left: 0px; width: 0px;"></div>
            </div>
            <div class="ps__rail-y" style="top: 0px; right: 0px;">
              <div class="ps__thumb-y" tabindex="0" style="top: 0px; height: 0px;"></div>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>
<?php
include "footer.php";
?>