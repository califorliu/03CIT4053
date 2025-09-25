<?php
session_start();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Michael Shop</title>

    <!-- Google font -->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,500,700" rel="stylesheet" />
    <!-- Bootstrap -->
    <link type="text/css" rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <!-- Slick -->
    <link type="text/css" rel="stylesheet" href="assets/css/slick.css" />
    <link type="text/css" rel="stylesheet" href="assets/css/slick-theme.css" />
    <!-- nouislider -->
    <link type="text/css" rel="stylesheet" href="assets/css/nouislider.min.css" />
    <!-- Font Awesome Icon -->
    <link rel="stylesheet" href="assets/css/font-awesome.min.css">
    <!-- Custom stlylesheet -->
    <link type="text/css" rel="stylesheet" href="assets/css/style.css" />
    <link type="text/css" rel="stylesheet" href="assets/css/accountbtn.css" />

    <style>
        #navigation {
            background: rgb(12, 0, 150);
            background: linear-gradient(90deg, rgba(12, 0, 150, 1) 0%, rgba(0, 74, 255, 1) 100%);
        }

        #header {
            background: rgb(68, 0, 150);
            background: linear-gradient(90deg, rgba(68, 0, 150, 1) 0%, rgba(0, 164, 255, 1) 100%);
        }

        #top-header {
            background: rgb(12, 0, 150);
            background: linear-gradient(90deg, rgba(12, 0, 150, 1) 0%, rgba(0, 74, 255, 1) 100%);
        }

        #footer {
            background: #7474BF;
            background: -webkit-linear-gradient(to right, #348AC7, #7474BF);
            background: linear-gradient(to right, #348AC7, #7474BF);
            color: #1E1F29;
        }

        #bottom-footer {
            background: #7474BF;
            background: -webkit-linear-gradient(to right, #348AC7, #7474BF);
            background: linear-gradient(to right, #348AC7, #7474BF);
        }

        .footer-links li a {
            color: #1E1F29;
        }

        .mainn-raised {
            margin: -7px 0px 0px;
            border-radius: 6px;
            box-shadow: 0 16px 24px 2px rgba(0, 0, 0, 0.14), 0 6px 30px 5px rgba(0, 0, 0, 0.12), 0 8px 10px -5px rgba(0, 0, 0, 0.2);

        }

        .glyphicon {
            display: inline-block;
            font: normal normal normal 14px/1 FontAwesome;
            font-size: inherit;
            text-rendering: auto;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        .glyphicon-chevron-left:before {
            content: "\f053"
        }

        .glyphicon-chevron-right:before {
            content: "\f054"
        }
    </style>

</head>

<body>
    <!-- HEADER -->
    <header>
        <!-- TOP HEADER -->
        <div id="top-header">
            <div class="container">
                <ul class="header-links pull-right">
                    <?php
                    include "functions/db.php";
                    if (isset($_SESSION["uid"])) {
                        $sql = "SELECT username FROM user_info WHERE 'uid'='$_SESSION[uid]'";
                        $query = mysqli_query($con, $sql);
                        $row = mysqli_fetch_array($query);
                        echo '
                            <li><a href="myorders.php"><i class="fa fa-shopping-basket"></i>My Order</a></li>
                            <li><a href="profile.php"><i class="fa fa-user-circle"></i>My Profile</a></li>
                            <li><a href="logout.php"><i class="fa fa-sign-in"></i>Log out</a></li>
                            ';
                    } else {
                        echo '
                            <li><a href="login.php"><i class="fa fa-sign-in"></i>Login</a></li>
                            <li><a href="register.php"><i class="fa fa-user-plus"></i>Register</a></li>
                            ';
                    }
                    ?>
                </ul>
            </div>
        </div>
        <!-- /TOP HEADER -->
        <!-- MAIN HEADER -->
        <div id="header">
            <!-- container -->
            <div class="container">
                <!-- row -->
                <div class="row">
                    <!-- LOGO -->
                    <div class="col-md-3">
                        <div class="header-logo">
                            <a href="index.php" class="logo">
                                <font style="font-style:normal; font-size: 33px;color: aliceblue;font-family: serif">
                                    Michael Shop
                                </font>
                            </a>
                        </div>
                    </div>
                    <!-- /LOGO -->
                    <!-- SEARCH BAR -->
                    <div class="col-md-6">
                        <div class="header-search">
                            <form onsubmit="return false">
                                <select class="input-select">
                                    <option value="0">All Categories</option>
                                    <option value="1">Men</option>
                                    <option value="1">Women </option>
                                </select>
                                <input class="input" id="search" type="text" placeholder="Search here">
                                <button id="search_btn" class="search-btn">Search</button>
                            </form>
                        </div>
                    </div>
                    <!-- /SEARCH BAR -->
                    <!-- ACCOUNT -->
                    <div class="col-md-3 clearfix">
                        <div class="header-ctn">
                            <!-- Cart -->
                            <div class="dropdown">
                                <a class="dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
                                    <i class="fa fa-shopping-cart"></i>
                                    <span>Your Cart</span>
                                    <div class="badge qty">0</div>
                                </a>
                                <div class="cart-dropdown">
                                    <div class="cart-list" id="cart_product">


                                    </div>

                                    <div class="cart-btns">
                                        <a href="cart.php" style="width:100%;"><i class="fa fa-edit"></i> edit cart</a>

                                    </div>
                                </div>

                            </div>
                            <!-- /Cart -->
                        </div>
                    </div>
                    <!-- /ACCOUNT -->
                </div>
                <!-- row -->
            </div>
            <!-- container -->
        </div>
        <!-- /MAIN HEADER -->
        <nav id='navigation'>
            <!-- container -->
            <div class="container" id="get_category_nav">
                <div id="responsive-nav">
                    <ul class="main-nav nav navbar-nav">
                        <li class="active"><a href="index.php">Home</a></li>
                        <?php
                        include "functions/db.php";
                        $sql = "SELECT * FROM category";
                        $query = mysqli_query($con, $sql);

                        if (mysqli_num_rows($query) > 0) {
                            foreach ($query as $key => $row) {
                                $cid = $row['cid'];
                                $cname = $row['cname'];
                                echo '
                            <li class="category" cid="' . $cid . '"><a href="store.php?c=' . $cid . '" class="cta-btn">' . $cname . '</a></li>
                        ';
                            }
                        }
                        ?>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    <!-- /HEADER -->