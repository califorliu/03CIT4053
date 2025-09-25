<?php
session_start();
$ip_add = getenv("REMOTE_ADDR");
include "db.php";

if (isset($_POST["category"])) {
	$category_query = "SELECT * FROM category";

	$run_query = mysqli_query($con, $category_query) or die(mysqli_error($con));
	echo "
            <div class='aside'>
							<h3 class='aside-title'>Categories</h3>
							<div class='btn-group-vertical'>
	";
	if (mysqli_num_rows($run_query) > 0) {
		$i = 1;
		while ($row = mysqli_fetch_array($run_query)) {
			$cid = $row["cid"];
			$cat_name = $row["cname"];
			$sql = "SELECT COUNT(*) AS count_items FROM product WHERE cid=$i";
			$query = mysqli_query($con, $sql);
			$row = mysqli_fetch_array($query);
			$count = $row["count_items"];
			$i++;
			echo "
                    <div type='button' class='btn navbar-btn category' cid='$cid'>
									
									<a href='store.php?c=$cid'>
										<span  ></span>
										$cat_name
										<small class='qty'>($count)</small>
									</a>
								</div>
                    
			";
		}
		echo "</div>";
	}
}

if (isset($_POST["page"])) {
	$cid = $_POST["cid"];
	$sql = "SELECT * FROM product Where cid='$cid'";
	$run_query = mysqli_query($con, $sql);
	$count = mysqli_num_rows($run_query);
	$pageno = ceil($count / 9);
	for ($i = 1; $i <= $pageno; $i++) {
		echo "
			<li><a href='#product-row' page='$i' id='page' cid='$cid'  class='active'>$i</a></li>
            
            
		";
	}
}

if (isset($_POST["getProduct"])) {
	$limit = 9;
	if (isset($_POST["setPage"])) {
		$pageno = $_POST["pageNumber"];
		$start = ($pageno * $limit) - $limit;
	} else {
		$start = 0;
	}
	if (isset($_POST["cid"])) {
		$cat_id = $_POST["cid"];
	} else {
		$cat_id = $_POST["cid"];
	}

	$product_query = "SELECT * FROM product as p,category as c WHERE p.cid = '$cat_id' AND p.cid=c.cid LIMIT $start,$limit";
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
                    <div class='product-rating'>";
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
		</div>
			";
		}
	}
}


if (isset($_POST["get_seleted_Category"]) || isset($_POST["search"])) {

	if (isset($_POST["get_seleted_Category"])) {
		$id = $_POST["cat_id"];
		$sql = "SELECT * FROM product as p,category as c WHERE p.cid = '$id' AND p.cid=c.cid ";
	} else {
		$keyword = $_POST["keyword"];
		$sql = "SELECT * FROM product as p,category as c WHERE p.cid=c.cid  AND pname LIKE '%$keyword%'";

	}

	$run_query = mysqli_query($con, $sql);
	while ($row = mysqli_fetch_array($run_query)) {
		$pro_id = $row['pid'];
		$pro_cat = $row['cid'];
		$pro_title = $row['pname'];
		$pro_price = $row['price'];
		$pro_image = $row['img'];
		$cat_name = $row["cname"];

		echo "
		<div class='col-md-4 col-xs-6'>
			<a href='product.php?p=$pro_id'><div class='product'>
			<div class='product-img'>
				<img  src='assets/product_images/$pro_image'  style='max-height: 170px;' alt=''>
				<div class='product-label'>
					<span class='sale'>-30%</span>
					<span class='new'>NEW</span>
				</div>
			</div></a>
			<div class='product-body'>
				<p class='product-category'>$cat_name</p>
				<h3 class='product-name header-cart-item-name'><a href='product.php?p=$pro_id'>$pro_title</a></h3>
				<h4 class='product-price header-cart-item-info'>$pro_price<del class='product-old-price'>$990.00</del></h4>
				<div class='product-rating'>";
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
				<button pid='$pro_id' id='product' href='#' tabindex='0' class='add-to-cart-btn'><i class='fa fa-shopping-cart'></i> add to cart</button>
			</div>
		</div>
	</div>
		";
	}
}



if (isset($_POST["addToCart"])) {
	$p_id = $_POST["proId"];
	if (isset($_SESSION["uid"])) {

		$user_id = $_SESSION["uid"];

		$sql = "SELECT * FROM cart WHERE pid = '$p_id' AND `uid` = '$user_id'";
		$run_query = mysqli_query($con, $sql);
		$count = mysqli_num_rows($run_query);
		if ($count > 0) {
			echo "
				<div class='alert alert-warning'>
						<a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
						<b>Product is already added into the cart Continue Shopping..!</b>
				</div>
			"; //not in video
		} else {
			$sql = "INSERT INTO `cart`
			(`pid`, `uid`, `qty`) 
			VALUES ('$p_id','$user_id','1')";
			mysqli_query($con, $sql);
		}
	}

}

//Count User cart item
if (isset($_POST["count_item"])) {
	//When user is logged in then we will count number of item in cart by using user session id
	if (isset($_SESSION["uid"])) {
		$sql = "SELECT COUNT(*) AS count_item FROM cart WHERE `uid` = $_SESSION[uid]";
		$query = mysqli_query($con, $sql);
		$row = mysqli_fetch_array($query);
		echo $row["count_item"];
		exit();
	}

}
//Get Cart Item From Database to Dropdown menu
if (isset($_POST["Common"])) {

	if (isset($_SESSION["uid"])) {
		//When user is logged in this query will execute
		$sql = "SELECT p.pid,p.pname,p.price,p.img,c.id,c.qty FROM product as p,cart as c WHERE p.pid=c.pid AND c.uid=$_SESSION[uid]";
		$query = mysqli_query($con, $sql);
		if ($query) {
			if (isset($_POST["getCartItem"])) {
				//display cart item in dropdown menu
				if (mysqli_num_rows($query) > 0) {
					$n = 0;
					$total_price = 0;
					while ($row = mysqli_fetch_array($query)) {
						$n++;
						$product_id = $row["pid"];
						$product_title = $row["pname"];
						$product_price = $row["price"];
						$product_image = $row["img"];
						$cart_item_id = $row["id"];
						$qty = $row["qty"];
						$total_price = $total_price + $product_price;
						echo '
                    <div class="product-widget">
												<div class="product-img">
													<img src="assets/product_images/' . $product_image . '" alt="">
												</div>
												<div class="product-body">
													<h3 class="product-name"><a href="product.php?p=' . $product_id . '">' . $product_title . '</a></h3>
													<h4 class="product-price"><span class="qty">' . $n . '</span>$' . $product_price . '</h4>
												</div>
												
											</div>';

					}
					echo '<div class="cart-summary">
				    <small class="qty">' . $n . ' Item(s) selected</small>
				    <h5>$' . $total_price . '</h5>
				</div>'
						?>
					<?php
					exit();
				}
			}
		}
		if (isset($_POST["checkOutDetails"])) {
			if (mysqli_num_rows($query) > 0) {
				//display user cart item with "Ready to checkout" button if user is not login
				echo '<div class="main ">
			<div class="table-responsive">
			<form method="post" action="login.php">
			
	               <table id="cart" class="table table-hover table-condensed" id="">
    				<thead>
						<tr>
							<th style="width:50%">Product</th>
							<th style="width:10%">Price</th>
							<th style="width:8%">Quantity</th>
							<th style="width:7%" class="text-center">Subtotal</th>
							<th style="width:10%"></th>
						</tr>
					</thead>
					<tbody>
                    ';
				$n = 0;
				while ($row = mysqli_fetch_array($query)) {
					$n++;
					$product_id = $row["pid"];
					$product_title = $row["pname"];
					$product_price = $row["price"];
					$product_image = $row["img"];
					$cart_item_id = $row["id"];
					$qty = $row["qty"];

					echo
						'
						<tr>
							<td data-th="Product" >
								<div class="row">
								
									<div class="col-sm-4 "><img src="assets/product_images/' . $product_image . '" style="height: 70px;width:75px;"/>
									<h4 class="nomargin product-name header-cart-item-name"><a href="product.php?p=' . $product_id . '">' . $product_title . '</a></h4>
									</div>
								</div>
							</td>
                            <input type="hidden" name="product_id[]" value="' . $product_id . '"/>
				            <input type="hidden" name="" value="' . $cart_item_id . '"/>
							<td data-th="Price"><input type="text" class="form-control price" value="' . $product_price . '" readonly="readonly"></td>
							<td data-th="Quantity">
								<input type="text" class="form-control qty" value="' . $qty . '" >
							</td>
							<td data-th="Subtotal" class="text-center"><input type="text" class="form-control total" value="' . $product_price . '" readonly="readonly"></td>
							<td class="actions" data-th="">
							<div class="btn-group">
								<a href="#" class="btn btn-info btn-sm update" update_id="' . $product_id . '"><i class="fa fa-refresh"></i></a>
								
								<a href="#" class="btn btn-danger btn-sm remove" remove_id="' . $product_id . '"><i class="fa fa-trash-o"></i></a>		
							</div>							
							</td>
						</tr>
					
                            
                            ';
				}

				echo '</tbody>
				<tfoot>
					
					<tr>
						<td><a href="store.php?c=1" class="btn btn-warning"><i class="fa fa-angle-left"></i> Continue Shopping</a></td>
						<td colspan="2" class="hidden-xs"></td>
						<td class="hidden-xs text-center"><b class="net_total" ></b></td>
						<div id="issessionset"></div>
                        <td>
							
							';
				if (!isset($_SESSION["uid"])) {
					echo '
					
							<a href="register.php" class="btn btn-success">Ready to Checkout</a></td>
								</tr>
							</tfoot>
				
							</table></div></div>';
				} else if (isset($_SESSION["uid"])) {
					//Paypal checkout form
					echo '
					</form>
					
						<form action="checkout.php" method="post">
							<input type="hidden" name="cmd" value="_cart">
							<input type="hidden" name="business" value="shoppingcart@support.com">
							<input type="hidden" name="upload" value="1">';

					$x = 0;
					$sql = "SELECT p.pid,p.pname,p.price,p.img,c.id,c.qty FROM product as p,cart as c WHERE p.pid=c.pid AND c.uid='$_SESSION[uid]'";
					$query = mysqli_query($con, $sql);
					while ($row = mysqli_fetch_array($query)) {
						$x++;
						echo

							'<input type="hidden" name="total_count" value="' . $x . '">
									<input type="hidden" name="item_name_' . $x . '" value="' . $row["pname"] . '">
								  	 <input type="hidden" name="item_number_' . $x . '" value="' . $x . '">
								     <input type="hidden" name="amount_' . $x . '" value="' . $row["price"] . '">
								     <input type="hidden" name="quantity_' . $x . '" value="' . $row["qty"] . '">';
					}

					echo
						'<input type="hidden" name="return" value="http://localhost/myfiles/public_html/payment_success.php"/>
					                <input type="hidden" name="notify_url" value="http://localhost/myfiles/public_html/payment_success.php">
									<input type="hidden" name="cancel_return" value="http://localhost/myfiles/public_html/cancel.php"/>
									<input type="hidden" name="currency_code" value="USD"/>
									<input type="hidden" name="custom" value="' . $_SESSION["uid"] . '"/>
									<input type="submit" id="submit" name="login_user_with_product" name="submit" class="btn btn-success" value="Ready to Checkout">
									</form></td>
									
									</tr>
									
									</tfoot>
									
							</table></div></div>    
								';
				}
			}
		}
	}



}

//Remove Item From cart
if (isset($_POST["removeItemFromCart"])) {
	$remove_id = $_POST["rid"];
	if (isset($_SESSION["uid"])) {
		$sql = "DELETE FROM cart WHERE pid = '$remove_id' AND `uid` = '$_SESSION[uid]'";
	}
	if (mysqli_query($con, $sql)) {
		echo "<div class='alert alert-danger'>
						<a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
						<b>Product is removed from cart</b>
				</div>";
		exit();
	}
}

//Update Item From cart
if (isset($_POST["updateCartItem"])) {
	$update_id = $_POST["update_id"];
	$qty = $_POST["qty"];
	if (isset($_SESSION["uid"])) {
		$sql = "UPDATE cart SET qty='$qty' WHERE pid = '$update_id' AND `uid` = '$_SESSION[uid]'";
	}
	if (mysqli_query($con, $sql)) {
		echo "<div class='alert alert-info'>
						<a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
						<b>Product is updated</b>
				</div>";
		exit();
	}
}




?>