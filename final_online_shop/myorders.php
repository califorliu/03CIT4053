<?php
include "functions/db.php";
include "header.php";
?>

<link href="assets/css/myorders.css" rel="stylesheet" />
<section class="section main main-raised">
    <div class="container-fluid ">
        <div class="wrap cf">
            <h1 class="projTitle">All Your Orders</h1>
            <div class="heading cf">
                <h1>My Orders</h1>
                <h1 style="margin-left:55%">Qty</h1>
                <a href="store.php?c=1" class="continue">Continue Shopping</a>
            </div>
            <div class="cart">
                <ul class="cartWrap">
                    <?php
                    if (isset($_SESSION["uid"])) {
                        $sql = "SELECT o.oid,p.pid,p.pname,p.price,p.img,op.qty,op.amt,o.total_amt,o.status FROM product as p,order_product as op,order_info as o WHERE p.pid=op.pid AND o.uid='$_SESSION[uid]' AND op.oid=o.oid ORDER BY `o`.`oid` DESC";
                        $query = mysqli_query($con, $sql);
                        //display cart item in dropdown menu
                    
                        if (mysqli_num_rows($query) > 0) {
                            $prev_old = 0;
                            $prev_total = 0;
                            $i = 1;
                            $numRows = mysqli_num_rows($query);
                            while ($row = mysqli_fetch_array($query)) {

                                $product_id = $row["pid"];
                                $product_title = $row["pname"];
                                $product_price = $row["price"];
                                $product_image = $row["img"];
                                $qty = $row["qty"];
                                $amt = $row["amt"];
                                $total_amt = $row["total_amt"];
                                $order_id = $row["oid"];
                                switch ($row['status']){
                                    case 0:
                                        $status = "received";
                                        break;
                                    case 1:
                                        $status = "shipping";
                                        break;
                                    case 2:
                                        $status = "complete";
                                        break;
                                }
                                ;

                                if ($prev_old == 0 || $prev_old == $order_id) {
                                    $prev_old = $order_id;
                                    $prev_total = $total_amt;
                                    $i++;

                                    echo '<li class="items even">
                                    <tr>
                                    <div class="infoWrap"> 
                                        <div class="cartSection">
                                        <img src="assets/product_images/' . $product_image . '" alt="' . $product_title . '" class="itemImg" />
                                        <p class="itemNumber">#' . $product_id . '</p>
                                        <h3>' . $product_title . '</h3>
                                        
                                        <p> ' . $qty . ' x $ ' . $product_price . '</p>
                                        
                                        <p class="stockStatus">' . $status . '</p>
                                        </div>  
                                    
                                        <div class="prodTotal cartSection"><p>' . $qty . '</p></div>
                                        <td>
                                        <div class="prodTotal cartSection">
                                        <p>$ ' . $product_price . '</p>
                                        </div>
                                        </td>
                                    </div>
                                    </tr>
                            </li>';


                                } else {
                                    $prev_old = $order_id;
                                    $i++;
                                    echo '
                            </ul>
                        </div>  
                        <div class="subtotal cf">
                            <ul>
                                <li class="totalRow"><span class="label">Subtotal</span><span class="value">$ ' . $prev_total . '</span></li>
                                <li class="totalRow"><span class="label">Shipping</span><span class="value">$ 0.00</span></li>
                                <li class="totalRow"><span class="label">Tax</span><span class="value">$ 0.00</span></li>
                                <li class="totalRow final"><span class="label">Total</span><span class="value">$' . $prev_total . '</span></li>
                            
                            </ul>
                        </div>
            
                        
                        <div class="cart">
                            <ul class="cartWrap">
                                <li class="items even">
                                <tr>
                                    <div class="infoWrap"> 
                                        <div class="cartSection">
                                        <img src="assets/product_images/' . $product_image . '" alt="' . $product_title . '" class="itemImg" />
                                        <p class="itemNumber">#' . $product_id . '</p>
                                        <h3>' . $product_title . '</h3>
                                        
                                        <p> ' . $qty . ' x $ ' . $product_price . '</p>
                                        
                                        <p class="stockStatus out">' . $status . '</p>
                                        </div>  
                                    
                                        <div class="prodTotal cartSection"><p>' . $qty . '</p></div>
                                        <td>
                                        <div class="prodTotal cartSection">
                                        <p>$ ' . $product_price . '</p>
                                        </div>
                                        </td>
                                    </div>
                                    </tr>
                                </li>
                                ';
                                    $prev_total = $total_amt;
                                }
                                if ($i == $numRows + 1) {
                                    echo '
                                    <div class="subtotal cf">
                                        <ul>
                                            <li class="totalRow"><span class="label">Subtotal</span><span class="value">$ ' . $prev_total . '</span></li>
                                            <li class="totalRow"><span class="label">Shipping</span><span class="value">$ 0.00</span></li>
                                            <li class="totalRow"><span class="label">Tax</span><span class="value">$ 0.00</span></li>
                                            <li class="totalRow final"><span class="label">Total</span><span class="value">$' . $prev_total . '</span></li>
                                        </ul>
                                    </div>
                                ';
                                }
                            }
                        }
                    }
                    ?>
                </ul>
            </div>
            <!--<li class="items even">Item 2</li>-->

        </div>
    </div>
</section>
<?php
include "footer.php";
?>