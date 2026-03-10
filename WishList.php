<?php
include "connection.php";
session_start();
if (isset($_SESSION["user"])) {
    $userid =  $_SESSION["user"]["id"];
    $useremi = $_SESSION["user"]["email"];
    $rs = Database::search("SELECT * FROM  `user` WHERE `id`='$userid' AND `email`='$useremi'");

    if ($rs->num_rows < 1) {
        header("Location:signin.php");
    }
    $user = $rs->fetch_assoc();
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Wishlist | MC STORE</title>

        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="css/animation.css">
        <link rel="stylesheet" href="css/responsive.css">

        <link rel="stylesheet" href="css/framework/bootstrap.min.css">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    </head>

    <body onload="Wishloa(1)">
        <?php
        include "header.php";
        ?>
        <section class="wishlistmainsec">
            <div class="wishsesecbody">
                <div class="col-12 d-flex justify-content-center align-items-center">
                    <div class="col-12 d-flex justify-content-center flex-column align-items-center">
                        <div class="usm-tit-body col-12 d-flex justify-content-center align-items-center mb-3">
                            <h1 class="ad1title">Wishlist</h1>
                        </div>

                        <?php

                        $wishrs = Database::search("SELECT * FROM `wishlist` WHERE `user_id`='$userid'");
                        $wishnum = $wishrs->num_rows;
                        if ($wishnum > '0') {
                        ?>
                            <div class="col-12 d-flex justify-content-center align-items-center d-flex  mt-2">
                                <div class="col-11 d-flex justify-content-center align-items-center">
                                    <div class="row gap-2 col-12 d-flex justify-content-center align-items-center" id="WishProData">




                                    </div>
                                </div>
                            </div>
                        <?php
                        } else {
                        ?>
                            <div class="col-12 d-flex justify-content-center align-items-center">

                                <div class="col-11 d-flex justify-content-center align-items-center ">

                                    <div class="col-12  d-flex justify-content-center align-items-center flex-column">
                                        <div class="col-12 d-flex justify-content-center align-items-center">
                                            <div class="col-8 col-lg-3 d-flex justify-content-center align-items-center">
                                                <img src="img/site-img/sitesecimg/whishlist.png" alt="" class="col-12">
                                            </div>
                                        </div>
                                        <div class="col-12 d-flex justify-content-center align-items-center">
                                            <h1 class="fw-bold fs-1  fa-fade text-secondary-emphasis"> Empty Wishlist</h1>
                                        </div>
                                        <div class="col-12 d-flex justify-content-center align-items-center">
                                            <div class="col-7 col-lg-4 d-flex justify-content-center align-items-center">
                                                <a href="home.php" class=" btn btn-outline-danger fw-bold fs-3 col-12"> <i class="fa-solid fa-bag-shopping fa-shake"></i> Continue Shoping</a>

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
            </div>

        </section>

        <script src="js/script.js"></script>
        <script src="js/framwork/bootstrap.bundle.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <style>
            .homeprocard {
                width: 250px;
            }

            @media (max-width:730px) {
                .homeprocard {
                    transition: all 0.2s ease;
                    width: 150px;
                }

                .homeprocard:hover {
                    width: 156px;
                }
            }
        </style>
    </body>

    </html>
<?php
} else {
    header("Location:Signin.php");
}
