<?php
include "connection.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Rports | MC STORE</title>
</head>

<body onload="LoadeReSelle(1)">

    <?php

    include "AdminHeader.php"
    ?>
    <section class="admin-dash-sec">
        <div class="col-12 d-flex flex-column justify-content-center align-items-center">
            <div class="adselti-body col-12 d-flex flex-column justify-content-center align-items-center mb-3">
                <h1 class="ad1title">MC STORE</h1>
                <h2 class="ad2title">Report Seller </h2>
            </div>


            <div class="col-11 selsdeta h-auto p-4">
                <div class="table-responsive" id="Repseldeta">

                </div>
            </div>
        </div>

       
    </section>
    <script src="js/script.js"></script>
    <script src="js/framwork/bootstrap.bundle.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        .admin-dash-sec {
            background-image: url("img/background/adminpanelbg.jpg");
            background-repeat: no-repeat;
            background-size: cover;
        }
    </style>
</body>

</html>