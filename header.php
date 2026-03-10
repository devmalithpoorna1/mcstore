
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="css/animation.css">
        <link rel="stylesheet" href="css/responsive.css">

        <link rel="stylesheet" href="css/framework/bootstrap.min.css">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    </head>

    <body>

        <section class="header-sec fixed-top">
            <nav class="navbar navbar-expand-lg bg-body-tertiary d-none d-lg-block">
                <div class="container-fluid">
                    <a class="navbar-brand d-flex justify-content-center align-items-center fw-bold" href="home.php">
                        <img src="img/sitelogo/MC-removebg.png" alt="Logo" width="80" height="80" class="d-inline-block align-text-top ">
                        MC STORE</a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <div class="col-12 d-flex">
                            <ul class="navbar-nav me-auto mb-2 mb-lg-0 d-flex justify-content-center justify-content-lg-start align-items-center gap-3 col-7">


                                <!-- <li class="nav-item col-12 col-lg-3 d-flex justify-content-center align-items-center usernav rounded-5 bg-primary-subtle">

                                <div class="col-10 col-lg-12 d-flex justify-content-center justify-content-lg-around bg-primary-subtle align-items-center rounded-5 p-0 p-lg-0">
                                    <div class="col-1 mx-2">
                                        <i class="fa-solid fa-list fa-fade "></i>
                                    </div>
                                    <div class="col-8 mx-1 bg-primary-subtle ">
                                        <select class="form-control bg-primary-subtle d-flex justify-content-center align-items-center  d-inline-flex focus-ring focus-ring-light py-1 px-2  border rounded-5" name="" id="NavBarCatSelect" onchange="NavBarCatLoade();">
                                            <option class="text-center rounded-4" value="0">Select Category</option>


                                            <?php
                                            $rs = Database::search("SELECT * FROM `category`");
                                            $num = $rs->num_rows;
                                            for ($x = 0; $x < $num; $x++) {
                                                $d = $rs->fetch_assoc();
                                            ?>
                                                <a href="ProductSingelView.php?products=<?php echo ($d["stock_id"]); ?>" class="text-decoration-none">
                                                    <div class="col-12">
                                                        <option value="<?php echo ($d["cat_id"]); ?>"><?php echo ($d["cat_name"]); ?></option>
                                                    </div>
                                                </a>

                                            <?php



                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                            </li> -->



                                <li class="nav-item col-12 col-lg-2 d-flex justify-content-center align-items-center usernav rounded-5 bg-primary-subtle">
                                    <a class="nav-link border rounded-5 p-1 btn bg-primary-subtle col-11 active  " href="home.php"><i class="fa-solid fa-house"></i>Home</a>
                                </li>


                                <li class="nav-item col-12 col-lg-2 d-flex justify-content-center align-items-center usernav rounded-5 bg-primary-subtle">
                                    <div class="dropdown">
                                        <button class="btn  dropdown-toggle focus-ring focus-ring-light py-1 px-2  border rounded-5" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            Categoris
                                        </button>
                                        <ul class="dropdown-menu">

                                            <?php
                                            $rs = Database::search("SELECT * FROM `category`");
                                            $num = $rs->num_rows;
                                            for ($x = 0; $x < $num; $x++) {
                                                $d = $rs->fetch_assoc();
                                            ?>
                                                <li>
                                                    <a class="dropdown-item" href="SingleCategoryViews.php?CateorysProducts=<?php echo ($d["cat_id"]); ?>"><?php echo ($d["cat_name"]); ?></a>
                                                </li>

                                            <?php



                                            }
                                            ?>


                                        </ul>
                                    </div>
                                </li>

                                <li class="nav-item col-12 col-lg-2 d-flex justify-content-center align-items-center  usernav bg-primary-subtle rounded-5">
                                    <a class="nav-link border rounded-5 p-1 btn bg-primary-subtle col-11" href="cart.php"><i class="fa-solid fa-cart-shopping"></i>Cart</a>
                                </li>
                            </ul>


                            <ul class="navbar-nav me-auto mb-2 mb-lg-0 d-flex justify-content-center justify-content-lg-end align-items-center gap-3 col-5">



                                <li class="nav-item col-12 col-lg-4 colmd-5 d-flex justify-content-center align-items-center  bg-warning-subtle rounded-5 usernav">


                                    <div class="dropdown  ">
                                        <button class="btn  dropdown-toggle focus-ring focus-ring-light py-1 px-2  border rounded-5" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            Hello , <?php echo ($_SESSION["user"]["first_name"]) ?>
                                        </button>
                                        <ul class="dropdown-menu ">
                                            <li><a class="dropdown-item" href="UserProfile.php"><i class="fa-regular fa-user mx-2"></i>Profile</a></li>
                                            <li><a class="dropdown-item" href="WishList.php"><i class="fa-regular fa-heart mx-2"></i>My Wishlist</a></li>
                                            <li><a class="dropdown-item" href="MyOrderHistory.php"><i class="fa-solid fa-clock-rotate-left mx-2"></i>Order History</a></li>
                                            <li><a class="dropdown-item" href="UserSellerFollowe.php"><i class="fa-solid fa-user-plus mx-2"></i>Following</a></li>

                                            <?php

                                            if (isset($_SESSION["user"])) {
                                            ?>
                                                <li><a class="dropdown-item text-danger" href="UserProfileSignout.php"><i class="fa-solid fa-arrow-right-from-bracket mx-2 "></i>Log Out</a></li>
                                            <?php
                                            } else {

                                            ?>
                                                <li><a class="dropdown-item text-primary" href="Signin.php"><i class="fa-solid fa-arrow-right-to-bracket mx-2 "></i>Register</a></li>
                                            <?php

                                            }

                                            ?>


                                        </ul>
                                    </div>
                                </li>
                            </ul>


                        </div>


                    </div>

                </div>
            </nav>




            <nav class="navbar bg-body-tertiary d-block d-lg-none">
                <div class="container-fluid">
                    <a class="navbar-brand d-flex justify-content-center align-items-center fw-bold" href="home.php">
                        <img src="img/sitelogo/MC-removebg.png" alt="Logo" width="80" height="80" class="d-inline-block align-text-top ">
                        MC STORE</a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
                        <div class="offcanvas-header">
                            <a class="navbar-brand d-flex justify-content-center align-items-center fw-bold" href="UserProfile.php">
                               Hi, <?php echo ($_SESSION["user"]["first_name"]) ?></a>
                            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                        </div>
                        <div class="offcanvas-body">
                            <ul class="navbar-nav justify-content-end flex-grow-1 pe-3 gap-2">
                                <li class="nav-item bg-primary-subtle rounded-3 mobusernav">
                                    <a class="nav-link text-center fw-bold" aria-current="page" href="home.php"><i class="fa-solid fa-house"></i>Home</a>
                                </li>

                                <li class="nav-item dropdown bg-primary-subtle rounded-3 mobusernav">
                                    <a class="nav-link dropdown-toggle text-center fw-bold" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Category
                                    </a>
                                    <ul class="dropdown-menu">
                                        <?php
                                        $rs = Database::search("SELECT * FROM `category`");
                                        $num = $rs->num_rows;
                                        for ($x = 0; $x < $num; $x++) {
                                            $d = $rs->fetch_assoc();
                                        ?>
                                            <li>
                                                <a class="dropdown-item" href="SingleCategoryViews.php?CateorysProducts=<?php echo ($d["cat_id"]); ?>"><?php echo ($d["cat_name"]); ?></a>
                                            </li>

                                        <?php



                                        }
                                        ?>

                                    </ul>
                                </li>
                                <li class="nav-item bg-primary-subtle rounded-3 mobusernav">
                                    <a class="nav-link text-center fw-bold" aria-current="page" href="cart.php"><i class="fa-solid fa-cart-shopping"></i>Cart</a>
                                </li>
                                <li class="nav-item dropdown bg-primary-subtle rounded-3 mobusernav">
                                    <a class="nav-link dropdown-toggle text-center fw-bold" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Page Info
                                    </a>
                                    <ul class="dropdown-menu">
                                        
                                            <li><a class="dropdown-item" href="UserProfile.php"><i class="fa-regular fa-user mx-2"></i>Profile</a></li>
                                            <li><a class="dropdown-item" href="WishList.php"><i class="fa-regular fa-heart mx-2"></i>My Wishlist</a></li>
                                            <li><a class="dropdown-item" href="MyOrderHistory.php"><i class="fa-solid fa-clock-rotate-left mx-2"></i>Order History</a></li>
                                            <li><a class="dropdown-item" href="UserSellerFollowe.php"><i class="fa-solid fa-user-plus mx-2"></i>Following</a></li>

                                            <?php

                                            if (isset($_SESSION["user"])) {
                                            ?>
                                                <li><a class="dropdown-item text-danger" href="#"><i class="fa-solid fa-arrow-right-from-bracket mx-2 "></i>Log Out</a></li>
                                            <?php
                                            } else {

                                            ?>
                                                <li><a class="dropdown-item text-primary" href="#"><i class="fa-solid fa-arrow-right-to-bracket mx-2 "></i>Register</a></li>
                                            <?php

                                            }

                                            ?>

                    
                                    </ul>
                                </li>
                            </ul>

                        </div>
                    </div>
                </div>
            </nav>



        </section>


        <script src="js/script.js"></script>

    </body>

    </html>
