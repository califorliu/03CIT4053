<?php
include("../functions/db.php");

?>

<div class="row" style="padding-top: 10vh;">
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6">
        <div class="card card-stats">
            <div class="card-header card-header-warning card-header-icon">
                <div class="card-icon">
                    <i class="material-icons">content_copy</i>
                </div>
                <p class="card-category">Total users</p>
                <h3 class="card-title">
                    <?php $query = "SELECT `uid` FROM user_info WHERE `type`=1";
                    $result = mysqli_query($con, $query);
                    if ($result) {
                        // it return number of rows in the table. 
                        $row = mysqli_num_rows($result);

                        printf(" " . $row);

                        // close the result. 
                    } ?>
                </h3>
            </div>

        </div>
    </div>
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6">
        <div class="card card-stats">
            <div class="card-header card-header-success card-header-icon">
                <div class="card-icon">
                    <i class="material-icons">store</i>
                </div>
                <p class="card-category">Total Catagories</p>
                <h3 class="card-title"> <?php $query = "SELECT cid FROM category";
                $result = mysqli_query($con, $query);
                if ($result) {
                    // it return number of rows in the table. 
                    $row = mysqli_num_rows($result);

                    printf(" " . $row);

                    // close the result. 
                } ?></h3>
            </div>

        </div>
    </div>
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6">
        <div class="card card-stats">
            <div class="card-header card-header-danger card-header-icon">
                <div class="card-icon">
                    <i class="material-icons">info_outline</i>
                </div>
                <p class="card-category">Total sellers</p>
                <h3 class="card-title">
                    <?php $query = "SELECT `uid` FROM user_info WHERE `type`=0";
                    $result = mysqli_query($con, $query);
                    if ($result) {
                        // it return number of rows in the table. 
                        $row = mysqli_num_rows($result);

                        printf(" " . $row);

                        // close the result. 
                    } ?></h3>
            </div>

        </div>
    </div>
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6">
        <div class="card card-stats">
            <div class="card-header card-header-info card-header-icon">
                <div class="card-icon">
                    <i class="fa fa-twitter"></i>
                </div>
                <p class="card-category">Total Orders</p>
                <h3 class="card-title"><?php $query = "SELECT `oid` FROM order_info";
                $result = mysqli_query($con, $query);
                if ($result) {
                    // it return number of rows in the table. 
                    $row = mysqli_num_rows($result);

                    printf(" " . $row);

                    // close the result. 
                } ?></h3>
            </div>

        </div>
    </div>
</div>