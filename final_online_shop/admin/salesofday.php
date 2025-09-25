<?php
session_start();
include("../functions/db.php");

error_reporting(0);
if (isset($_GET['action']) && $_GET['action'] != "" && $_GET['action'] == 'delete') {
  $order_id = $_GET['order_id'];

  /*this is delet query*/
  mysqli_query($con, "delete from order_info where `oid`='$order_id'") or die("delete query is incorrect...");
}

///pagination
$page = $_GET['page'];

if ($page == "" || $page == "1") {
  $page1 = 0;
} else {
  $page1 = ($page * 10) - 10;
}

include "sidenav.php";
include "topheader.php";

if (isset($_POST["update_status"])) {
  $order_id = $_POST['order_id'];
  $status = $_POST['status'];
  // echo "<script>alert('$order_id,$status')</script>";
  mysqli_query($con, "UPDATE order_info SET `status`=$status WHERE `oid`=$order_id") or die("update query is incorrect...");
  $statuslist = ['Received', 'Shipping', 'Complete'];
  echo '<script>alert("order ' . $order_id . '\'s status has been changed to ' . $statuslist[$status] . '")</script>';
}

?>
<!-- End Navbar -->
<div class="content">
  <div class="container-fluid">
    <!-- your content here -->
    <?php
    $query = "SELECT DATE_FORMAT(ForDate,'%m-%d') AS ForDate, day_total FROM
              (SELECT DATE(time) AS ForDate,
                      SUM(total_amt) AS day_total
              FROM   order_info
              GROUP BY ForDate
              ORDER BY ForDate DESC LIMIT 7) AS 7days ORDER BY ForDate;";
    $fordate = [];
    $day_total = [];
    $results = mysqli_query($con, $query);
    while ($row = mysqli_fetch_array($results)) {
      array_push($fordate,"'".$row["ForDate"]."'");
      array_push($day_total,$row["day_total"]);
    }
    substr_replace($fordate,'',-1);
    echo substr_replace($day_total,'',-1);
    ?>
    <div class="chart">
      <div id="main" style="width: 600px;height:400px;"></div>
      <script type="text/javascript">
        var chartDom = document.getElementById('main');
        var myChart = echarts.init(chartDom, 'dark');
        var option;

        option = {
          title: {
                text: 'Sales in the last 7 days'
            },
          xAxis: {
            type: 'category',
            data: [<?php echo implode(",",$fordate); ?>]
          },
          yAxis: {
            type: 'value'
          },
          series: [
            {
              data: [<?php echo implode(",",$day_total); ?>],
              type: 'line'
            }
          ]
        };

        option && myChart.setOption(option);

      </script>
    </div>
    <div class="col-md-14">
      <div class="card ">
        <div class="card-header card-header-primary">
          <h4 class="card-title">sales / Page
            <?php echo $page; ?>
          </h4>
        </div>

        <div class="card-body">

          <div class="table-responsive ps">
            <table class="table table-hover tablesorter " id="">
              <thead class=" text-primary">
                <tr>
                  <th>order_id</th>
                  <th>Products</th>
                  <th>Contact</th>
                  <th>Email</th>
                  <th>Address</th>
                  <th>amount</th>
                  <th>Quantity</th>
                  <th>Status</th>
                  <th>Update Status</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $query = "SELECT o.oid,o.uid,u.email,u.phone,u.address,o.total_amt,o.pcount,o.status FROM order_info as o, user_info as u WHERE o.uid=u.uid";
                $run = mysqli_query($con, $query);
                if (mysqli_num_rows($run) > 0) {


                  while ($row = mysqli_fetch_array($run)) {
                    $order_id = $row['oid'];
                    $email = $row['email'];
                    $phone = $row['phone'];
                    $address = $row['address'];
                    $total_amount = $row['total_amt'];
                    $user_id = $row['uid'];
                    $qty = $row['pcount'];
                    $status = $row['status'];
                    echo '<tr><form method="POST" id="' . $order_id . '"><td>';
                    echo $order_id ?>
                    </td>
                    <td>
                      <?php
                      $query1 = "SELECT * FROM order_product where `oid` = $order_id";
                      $run1 = mysqli_query($con, $query1);
                      while ($row1 = mysqli_fetch_array($run1)) {
                        $product_id = $row1['pid'];

                        $query2 = "SELECT * FROM product where `pid` = $product_id";
                        $run2 = mysqli_query($con, $query2);

                        while ($row2 = mysqli_fetch_array($run2)) {
                          $product_title = $row2['pname'];
                          ?>
                          <?php echo $product_title ?><br>
                        <?php }
                      } ?>
                    </td>
                    <td>
                      <?php echo $phone ?>
                    </td>
                    <td>
                      <?php echo $email ?>
                    </td>
                    <td>
                      <?php echo $address ?>
                    </td>
                    <td>
                      <?php echo $total_amount ?>
                    </td>
                    <td>
                      <?php echo $qty ?>
                    </td>
                    <td>
                      <?php
                      $statuslist = ['Received', 'Shipping', 'Complete'];
                      $output = '<select name="status" id="status" class="form-control" form="' . $order_id . '">';
                      for ($i = 0; $i < 3; $i++) {
                        $output .= '<option value="' . $i . '" style="background-color:black" ' . ($status == $i ? 'selected' : '') . '>' . $statuslist[$i] . '</option>';
                      }
                      $output .= '</select>';
                      echo $output;
                      echo '</td><td>';
                      echo '<input type="hidden" name="order_id" value="' . $order_id . '" form="' . $order_id . '">';
                      echo '<button class="btn btn-info btn-sm" type="submit" name="update_status" form="' . $order_id . '">
                        <i class="fa fa-refresh"></i></button>';
                      ?>
                    </td>

                    </tr>
                    </form>
                  <?php } ?>

                </tbody>
                <?php
                } else {
                  echo "<center><h2>No users Available</h2><br><hr></center>";
                }
                ?>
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