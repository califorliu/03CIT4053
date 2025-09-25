
    <?php
session_start();
include("../functions/db.php");

error_reporting(0);
if(isset($_GET['action']) && $_GET['action']!="" && $_GET['action']=='delete')
{
$order_id=$_GET['order_id'];

/*this is delet query*/
mysqli_query($con,"delete from order_info where `oid`='$order_id'")or die("delete query is incorrect...");
} 

///pagination
$page=$_GET['page'];

if($page=="" || $page=="1")
{
$page1=0;	
}
else
{
$page1=($page*10)-10;	
}

include "sidenav.php";
include "topheader.php";

?>
      <!-- End Navbar -->
      <div class="content">
        <div class="container-fluid">
          <!-- your content here -->
          <div class="col-md-14">
            <div class="card ">
              <div class="card-header card-header-primary">
                <h4 class="card-title">Activity  / Page <?php echo $page;?> </h4>
              </div>
              <div class="card-body">
                <div class="table-responsive ps">
                  <table class="table table-hover tablesorter " id="">
                    <thead class=" text-primary">
                      <tr><th>User_id</th><th>Username</th><th>Email</th><th>Phone</th><th>CreateTime</th><th></th>
                    </tr></thead>
                    <tbody>
                      <?php 
                        $result=mysqli_query($con,"select `uid`,username, email,phone,createtime from user_info Limit $page1,10")or die ("query 1 incorrect.....");

                        while(list($user_id,$username,$email,$mobile,$createtime)=mysqli_fetch_array($result))
                        {	
                        echo "<tr><td>$user_id</td><td>$username</td><td>$email</td><td>$mobile</td><td>$createtime</td>

                        </tr>";
                        }
                        ?>
                    </tbody>
                  </table >
                  
                  
                <div class="ps__rail-x" style="left: 0px; bottom: 0px;"><div class="ps__thumb-x" tabindex="0" style="left: 0px; width: 0px;"></div></div><div class="ps__rail-y" style="top: 0px; right: 0px;"><div class="ps__thumb-y" tabindex="0" style="top: 0px; height: 0px;"></div></div></div>
              </div>

            </div>
          </div>
             <div class="col-md-14">
            <div class="card ">
              <div class="card-header card-header-primary">
                <h4 class="card-title">Activity  / Supplier</h4>
              </div>
              <div class="card-body">
                <div class="table-responsive ps">
                  <table class="table table-hover tablesorter " id="">
                    <thead class=" text-primary">
                    <tr><th>User_id</th><th>Username</th><th>Email</th><th>Phone</th><th>CreateTime</th><th></th>
                    </tr></thead>
                    <tbody>
                      <?php 
                        $result=mysqli_query($con,"select `uid`,username, email,phone,createtime from user_info Limit $page1,10")or die ("query 1 incorrect.....");

                        while(list($user_id,$username,$email,$mobile,$createtime)=mysqli_fetch_array($result))
                        { 
                        echo "<tr><td>$user_id</td><td>$username</td><td>$email</td><td>$mobile</td><td>$createtime</td>

                        </tr>";
                        }
                        ?>
                    </tbody>
                  </table >
                  
                  
                <div class="ps__rail-x" style="left: 0px; bottom: 0px;"><div class="ps__thumb-x" tabindex="0" style="left: 0px; width: 0px;"></div></div><div class="ps__rail-y" style="top: 0px; right: 0px;"><div class="ps__thumb-y" tabindex="0" style="top: 0px; height: 0px;"></div></div></div>
              </div>
              
            </div>
          </div>

          
        </div>
      </div>

      <?php
include "footer.php";
?>