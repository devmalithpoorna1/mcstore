<?php
session_start();
require "connection.php";

if (isset($_SESSION["user"])) {


    $userId = $_SESSION["user"]["id"];

    $rs = Database::search("SELECT * FROM `cart` WHERE `user_id`='$userId'");
    $num = $rs->num_rows;


?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>CART | MC STORE</title>

        <link rel="stylesheet" href="css/framework/bootstrap.min.css">
        <link rel="stylesheet" href="css/style.css">



        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    </head>

    <body onload="CartListLoa()">


        <?php include "header.php"; ?>


        <section class="cart-main-sec">
            <div class="cartsecbody">



                <div class="col-12 d-flex flex-column justify-content-center align-items-center">

                    <!-- Cart Title -->

                    <div class="col-12  d-flex flex-column justify-content-center align-items-center cartbody mb-2">
                        <h2 class="carttileh2 text-center">MC STORE</h2>
                        <span class="d-flex text-center justify-content-center align-items-center"><i class="fa-solid fa-cart-shopping fs-3 mx-2"></i>
                            <h4 class="carttitleh4">Cart</h4>
                        </span>
                    </div>

                    <div class="col-12 d-flex flex-column mb-2 mt-2 justify-content-center align-items-center rounded-3">
                        <?php

                        $rs4 = Database::search("SELECT * FROM `cart` WHERE user_id = '$userId'");
                        $data = $rs4->num_rows;
                        if ($data > 0) {
                        ?>
                            <div class="col-12 col-lg-9 p-1 d-flex flex-column justify-content-center align-items-center" id="CartListProdArea">

                            </div>
                    </div>
                <?php
                        } else {
                ?>
                    <div class="col-12 d-flex justify-content-center align-items-center">

                        <div class="col-11 d-flex justify-content-center align-items-center ">

                            <div class="col-12  d-flex justify-content-center align-items-center flex-column">
                                <div class="col-12 d-flex justify-content-center align-items-center">
                                    <div class="col-8 col-lg-4 d-flex justify-content-center align-items-center">
                                        <img src="img/site-img/sitesecimg/emptycart.png" alt="" class="col-12">
                                    </div>
                                </div>
                                <div class="col-12 d-flex justify-content-center align-items-center">
                                    <h1 class="fw-bold fs-1  fa-fade text-secondary-emphasis"> Empty Cart</h1>
                                </div>
                                <div class="col-12 d-flex justify-content-center align-items-center">
                                    <div class="col-7 col-lg-4 d-flex justify-content-center align-items-center">
                                        <a href="home.php" class=" btn btn-outline-primary fw-bold fs-3 col-12"> <i class="fa-solid fa-bag-shopping fa-shake"></i> Continue Shoping</a>

                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>

                <?php
                        }

                ?>

                </div>



            </div>
        </section>


        <script src="js/framwork/bootstrap.bundle.js"></script>
        <script src="js/script.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script type="text/javascript" src="https://www.payhere.lk/lib/payhere.js"></script>
    </body>

    </html>
<?php
} else {
    header("Location:Signin.php");
}
?>