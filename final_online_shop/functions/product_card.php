<?php
function display_card($arr)
{
    include 'functions/db.php';
    $product_query = "SELECT * FROM product as p,category as c WHERE p.cid=c.cid AND pid IN (" . implode(',', $arr) . ")";
    $run_query = mysqli_query($con, $product_query);
    if (mysqli_num_rows($run_query) > 0) {
        while ($row = mysqli_fetch_array($run_query)) {
            $pro_id = $row['pid'];
            $pro_cat = $row['cid'];
            $pro_title = $row['pname'];
            $pro_price = $row['price'];
            $pro_image = $row['img'];
            $cat_name = $row["cname"];

            echo "           
            <div class='product'>
                <a href='product.php?p=$pro_id'>
                    <div class='product-img'>
                        <img src='assets/product_images/$pro_image' style='max-height: 170px;' alt=''>
                        <div class='product-label'>
                            <span class='sale'>-30%</span>
                            <span class='new'>NEW</span>
                        </div>
                    </div>
                </a>
                <div class='product-body'>
                    <p class='product-category'>$cat_name</p>
                    <h3 class='product-name header-cart-item-name'><a href='product.php?p=$pro_id'>$pro_title</a></h3>
                    <h4 class='product-price header-cart-item-info'>$pro_price<del class='product-old-price'>$990.00</del></h4>
                    <div class='product-rating'>
                    ";
            $rating_query = "SELECT ROUND(AVG(rating),1) AS avg_rating  FROM review WHERE pid='$pro_id '";
            $run_review_query = mysqli_query($con, $rating_query);
            $review_row = mysqli_fetch_array($run_review_query);

            if ($review_row > 0) {
                $avg_count = $review_row["avg_rating"] ?: 0;
                $i = 1;
                while ($i <= round($avg_count)) {
                    $i++;
                    echo '
                        <i class="fa fa-star"></i>';
                }
                $i = 1;
                while ($i <= 5 - round($avg_count)) {
                    $i++;
                    echo '
                        <i class="fa fa-star-o empty"></i>';
                }

            }
            echo "
                    </div>
                </div>
            <div class='add-to-cart'>
                <button pid='$pro_id' id='product' class='add-to-cart-btn block2-btn-towishlist' href='#'><i class='fa fa-shopping-cart'></i> add to cart</button>
            </div>
        </div>
			";
        }
        ;
    }
}

function display_widget($arr)
{
    include 'functions/db.php';
    $product_query = "SELECT * FROM product as p,category as c WHERE p.cid=c.cid AND pid IN (" . implode(',', $arr) . ")";
    $run_query = mysqli_query($con, $product_query);
    if (mysqli_num_rows($run_query) > 0) {
        while ($row = mysqli_fetch_array($run_query)) {
            $pro_id = $row['pid'];
            $pro_cat = $row['cid'];
            $pro_title = $row['pname'];
            $pro_price = $row['price'];
            $pro_image = $row['img'];
            $cat_name = $row["cname"];
            echo '
            <div class="product-widget">
                <div class="product-img">
                    <img src="assets/product_images/' . $pro_image . '" alt="">
                </div>
                <div class="product-body">
                    <p class="product-category">' . $cat_name . '</p>
                    <h3 class="product-name"><a href="product.php?p=' . $pro_id . '">' . $pro_title . '</a></h3>
                    <h4 class="product-price">' . $pro_price . ' <del class="product-old-price">$990.00</del></h4>
                </div>
            </div>
            ';
        }
        ;
    }
}

function display_category($arr)
{
    include 'functions/db.php';
    $product_query = "SELECT * FROM category WHERE cid IN (" . implode(',', $arr) . ")";
    $run_query = mysqli_query($con, $product_query);
    if (mysqli_num_rows($run_query) > 0) {
        while ($row = mysqli_fetch_array($run_query)) {
            $cid = $row['cid'];
            $cname = $row['cname'];

            echo '
            <div class="col-md-4 col-xs-6">
                <a href="store.php?c='.$cid.'">
                    <div class="shop">
                        <div class="shop-img">
                            <img src="./assets/img/shop'.$cid.'.png" alt="">
                        </div>
                        <div class="shop-body">
                            <h3>'.$cname.'<br>Collection</h3>
                            <a href="store.php?c='.$cid.'" class="cta-btn">Shop now <i
                                    class="fa fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                </a>
            </div>
            ';
        }
    }
}
?>