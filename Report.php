<?php

session_start();

if (isset($_SESSION["admin"])) {

?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Dashboard | MC STORE</title>
        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="css/animation.css">
        <link rel="stylesheet" href="css/responsive.css">

        <link rel="stylesheet" href="css/framework/bootstrap.min.css">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    </head>

    <body onload="loadeUsers(1);">
        <?php

        include "AdminHeader.php"
        ?>
        <section class="usem-sec">
            <div class="container-fluid ">
                <div class="usm-tit-body col-12 d-flex flex-column justify-content-center align-items-center mb-3">
                    <h1 class="ad1title">MC STORE</h1>
                    <h2 class="ad2title">Reports</h2>
                </div>

                <div class=" row col-12 d-flex justify-content-center align-items-center flex-column flex-lg-row gap-3">

                    <a class=" card text-decoration-none d-flex justify-content-center align-items-center border-danger stockreports border-3 rounded-5" href="AdminUserReports.php">
                        <div class="col-11 d-flex flex-lg-column justify-content-center align-items-center">
                            <div class="col-2 col-lg-9 d-flex flex-column justify-content-center align-items-center p-1">
                                <img src="img/site-img/report/user-reports.png" alt="" class="col-12 rounded-3">
                            </div>
                            <div class="col-10 d-flex justify-content-center align-items-center">
                                <h3 class=" text-center repottext">User Reports</h3>
                            </div>
                        </div>
                    </a>


                    <a class=" card text-decoration-none d-flex justify-content-center align-items-center border-danger stockreports border-3 rounded-5" href="AdminSellerRepots.php">
                        <div class="col-11 d-flex flex-lg-column justify-content-center align-items-center">
                            <div class="col-2 col-lg-9 d-flex flex-column justify-content-center align-items-center p-1">
                                <img src="img/site-img/report/seller-report.png" alt="" class="col-12 rounded-3">
                            </div>
                            <div class="col-10 d-flex justify-content-center align-items-center">
                                <h3 class=" text-center repottext">Seller Reports</h3>
                            </div>
                        </div>
                    </a>


                    <a class=" card text-decoration-none d-flex justify-content-center align-items-center border-danger stockreports border-3 rounded-5" href="AdminProductRepots.php">
                        <div class="col-11 d-flex flex-lg-column justify-content-center align-items-center">
                            <div class="col-2 col-lg-9 d-flex flex-column justify-content-center align-items-center p-1">
                                <img src="img/site-img/report/product-report.png" alt="" class="col-12 rounded-3">
                            </div>
                            <div class="col-10 d-flex justify-content-center align-items-center">
                                <h3 class=" text-center repottext">Product Reports</h3>
                            </div>
                        </div>
                    </a>


                    <a class=" card text-decoration-none d-flex justify-content-center align-items-center border-danger stockreports border-3 rounded-5" href="AdminStockRepots.php">
                        <div class="col-11 d-flex flex-lg-column justify-content-center align-items-center">
                            <div class="col-2 col-lg-9 d-flex flex-column justify-content-center align-items-center p-1">
                                <img src="img/site-img/report/stock-report.png" alt="" class="col-12 rounded-3">
                            </div>
                            <div class="col-10 d-flex justify-content-center align-items-center">
                                <h3 class=" text-center repottext">Stock Reports</h3>
                            </div>
                        </div>
                    </a>


                    <a class=" card text-decoration-none d-flex justify-content-center align-items-center border-danger stockreports border-3 rounded-5" href="AdminListningRepots.php">
                        <div class="col-11 d-flex flex-lg-column justify-content-center align-items-center">
                            <div class="col-2 col-lg-9 d-flex flex-column justify-content-center align-items-center p-1">
                                <img src="img/site-img/report/listning-report.png" alt="" class="col-12 rounded-3">
                            </div>
                            <div class="col-10 d-flex justify-content-center align-items-center">
                                <h3 class=" text-center repottext">Listing Reports</h3>
                            </div>
                        </div>
                    </a>



                </div>

            </div>



        </section>

        <style>
            .usem-sec {
                background-image: url("img/background/adminpanelbg.jpg");
                background-repeat: no-repeat;
                background-size: cover;
                position: absolute;
                width: 100%;
            }

            .usedeta {
                animation: adtable 3s ease;
                transition: all 0.4s;
            }

            @keyframes adtable {
                0% {
                    transform: translateY(-50px);
                }

                100% {
                    transform: translateY(0px);
                }
            }

            .stockreports {
                transition: all 0.4s ease;
                width: 350px;



            }
        </style>
        <script src="js/script.js"></script>
        <script src="js/showpassword.js"></script>
        <script src="js/framwork/bootstrap.bundle.js"></script>
    </body>

    </html>
<?php
} else {
    header("Location:AdminSignin.php");
}

?>