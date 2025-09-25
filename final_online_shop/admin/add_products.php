<?php
session_start();
include("../functions/db.php");


if (isset($_POST['btn_save'])) {
  $product_name = $_POST['product_name'];
  $category = $_POST['category'];
  $price = $_POST['price'];

  //picture coding
  $picture_name = $_FILES['picture']['name'];
  $picture_type = $_FILES['picture']['type'];
  $picture_tmp_name = $_FILES['picture']['tmp_name'];
  $picture_size = $_FILES['picture']['size'];

  if ($picture_type == "image/jpeg" || $picture_type == "image/jpg" || $picture_type == "image/png" || $picture_type == "image/gif") {
    if ($picture_size <= 50000000)

      $pic_name = time() . "_" . $picture_name;
    move_uploaded_file($picture_tmp_name, "../assets/product_images/" . $pic_name);

    mysqli_query($con, "insert into product (cid, pname,price,img) values ('$category','$product_name','$price','$pic_name')") or die("query incorrect");

    header("location: sumit_form.php?success=1");
  }

  mysqli_close($con);
}
include "sidenav.php";
include "topheader.php";
?>
<!-- End Navbar -->
<div class="content">
  <div class="container-fluid">
    <form action="" method="post" type="form" name="form" enctype="multipart/form-data">
      <div class="row">


        <div class="col-md-7">
          <div class="card">
            <div class="card-header card-header-primary">
              <h5 class="title">Add Product</h5>
            </div>
            <div class="card-body">

              <div class="row">

                <div class="col-md-12">
                  <div class="form-group">
                    <label>Product Title</label>
                    <input type="text" id="product_name" required name="product_name" class="form-control">
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="">
                    <label for="">Add Image</label>
                    <input type="file" name="picture" required class="btn btn-fill btn-success" id="picture">
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="form-group">
                    <label>Category</label>
                    <?php
                    include("../functions/db.php");
                    echo '<select name="category" id="category" class="form-control">';
                    $query = "SELECT cid, cname FROM category;";
                    $results = mysqli_query($con, $query);
                    while ($row = mysqli_fetch_array($results)) {
                      $cid = $row["cid"];
                      $cname = $row["cname"];
                      echo '<option value='.$cid.'" style="background-color:black">' . $cname . '</option>';
                    }
                    echo '</select>';
                    ?>
                  </div>
                </div>

                <div class="col-md-12">
                  <div class="form-group">
                    <label>Pricing</label>
                    <input type="text" id="price" name="price" required class="form-control">
                  </div>
                </div>
              </div>
              <div class="card-footer">
                <button type="submit" id="btn_save" name="btn_save" required class="btn btn-fill btn-primary">Update
                  Product</button>
              </div>


            </div>

          </div>
        </div>
        <!-- <div class="col-md-5">
            <div class="card">
              <div class="card-header card-header-primary">
                <h5 class="title">Categories</h5>
              </div>
              <div class="card-body">
                
                  <div class="row">
                    
                    <div class="col-md-12">
                      <div class="form-group">
                        <label>Category ID</label>
                        <input type="number" id="product_type" name="product_type" class="form-control">
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="form-group">
                        <label for="">Category Name</label>
                        <input type="number" id="brand" name="brand" required class="form-control">
                      </div>
                    </div>
                
              </div>

            </div>
          </div> -->

      </div>
    </form>

  </div>
</div>
<?php
include "footer.php";
?>