<?php

include "connection.php";

session_start();

if (isset($_SESSION["admin"])) {

?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Listning Management | MC STOR</title>

        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="css/animation.css">
        <link rel="stylesheet" href="css/responsive.css">

        <link rel="stylesheet" href="css/framework/bootstrap.min.css">
        <link rel="stylesheet" href="css/framework/semantic.min.css">


        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
        <link rel="stylesheet" href="@sweetalert2/theme-bootstrap-4/bootstrap-4.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    </head>

    <body onload="loadeList(1)">

        <?Php include "AdminHeader.php"  ?>


        <section class="selle-sec">

            <div class="container-fluid">
                <div class="adselti-body col-12 d-flex flex-column justify-content-center align-items-center mb-3">
                    <h1 class="ad1title">MC STORE</h1>
                    <h2 class="ad2title">Listning Management</h2>
                </div>

                <!-- Table -->
                <div class="col-12 selsdeta h-auto p-4">
                    <div class="table-responsive" id="Listdeta">

                    </div>
                </div>

            </div>

        </section>



        <style>
            .selle-sec {
                background-image: url("img/background/adminpanelbg.jpg");
                background-size: cover;
                background-repeat: no-repeat;
                position: absolute;
                width: 100%;
            }

            .selsdeta {
                animation: adtable 3s ease;
                transition: all 0.4s;
            }

            .prodimg {
                border: 7px double black;
                border-radius: 10px;
            }

            .subupimg {
                border: 7px double black;
                border-radius: 10px;
                width: 50%;
                height: 110px;
            }


            @keyframes adtable {
                0% {
                    transform: translateY(-50px);
                }

                100% {
                    transform: translateY(0px);
                }
            }
        </style>
        <script src="js/script.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="js/framwork/bootstrap.bundle.js"></script>
        <script src="sweetalert2/dist/sweetalert2.min.js"></script>


    </body>

    </html>
<?php
} else {
    header("Location:AdminSignin.php");
}
?>