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
        <title>Admin | Dashboard</title>
        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="css/responsive.css">
        <link rel="stylesheet" href="css/framwork/bootstrap.min.css">
    </head>

    <body onload="userchart(); DatePro(); qty(); TopSelle(); LoadeCate(); LoadeBrand(); LoadeProvince();">

        <?php

        include "AdminHeader.php"
        ?>
        <section class="admin-dash-sec">
            <div class="col-12 d-flex flex-column justify-content-center align-items-center">
                <div class="adselti-body col-12 d-flex flex-column justify-content-center align-items-center mb-3">
                    <h1 class="ad1title">MC STORE</h1>
                    <h2 class="ad2title">Admin DashBoard</h2>
                </div>
                <div class="col-12 d-flex justify-content-center align-items-center mb-2">

                    <div class="col-12 d-flex justify-content-center align-items-center gap-2" style="flex-wrap: wrap;">
                        <?php
                        $usrs = Database::search("SELECT * FROM `user`");
                        $usnum = $usrs->num_rows;
                        ?>
                        <div class="admcardbody">
                            <h2 class="">Users</h2>
                            <option id="uid" class="admcadh1 fs-1"><?php echo ($usnum) ?></option>
                        </div>
                        <?php
                        ?>

                        <?php
                        $selrs = Database::search("SELECT * FROM `seller`");
                        $selnum = $selrs->num_rows;
                        ?>
                        <div class="admcardbody">
                            <h2 class="">Sellers</h2>
                            <h1 class="admcadh1"><?php echo ($selnum) ?></h1>
                        </div>
                        <?php
                        ?>
                        <?php
                        $prrs = Database::search("SELECT * FROM `product`");
                        $prnum = $prrs->num_rows;
                        ?>
                        <div class="admcardbody">
                            <h3 class="">Products</h3>
                            <h1 class="admcadh1"><?php echo ($prnum) ?></h1>
                        </div>
                        <?php
                        ?>
                        <?php
                        $strs = Database::search("SELECT * FROM `stock`");
                        $stnum = $strs->num_rows;
                        ?>
                        <div class="admcardbody">
                            <h2 class="">Stocks</h2>
                            <h1 class="admcadh1"><?php echo ($stnum) ?></h1>
                        </div>
                        <?php
                        ?>

                    </div>

                </div>

                <!-- line chart body -->
                <div class="col-12 d-flex justify-content-center align-items-center mt-2 mb-3">
                    <div class="col-11 d-flex justify-content-center align-items-center admchacardbody p-2 rounded-2">
                        <div class="col-12 d-flex flex-wrap justify-content-around align-items-center gap-2 p-3">
                            <div class="admchacard">
                                <div class="col-12 d-flex flex-column mb-3">
                                    <h4>Users</h4>
                                    <div class="progress" role="progressbar" aria-label="Animated striped example" aria-valuenow="75" aria-valuemin="0" aria-valuemax="1000">

                                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" id="user" style="width: <?php echo ($usnum) ?>%;"><?php echo ($usnum) ?>%</div>
                                    </div>
                                </div>
                                <div class="col-12 d-flex flex-column mb-3">
                                    <h4>Seller</h4>
                                    <div class="progress" role="progressbar" aria-label="Animated striped example" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100">

                                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" id="user" style="width: <?php echo ($selnum) ?>%;"><?php echo ($selnum) ?>%</div>
                                    </div>
                                </div>
                                <div class="col-12 d-flex flex-column mb-3">
                                    <h4>Prodcuts</h4>
                                    <div class="progress" role="progressbar" aria-label="Animated striped example" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100">

                                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-warning text-dark" id="user" style="width: <?php echo ($prnum) ?>%;"><?php echo ($prnum) ?>%</div>
                                    </div>
                                </div>
                                <div class="col-12 d-flex flex-column mb-3">
                                    <h4>Stocks</h4>
                                    <div class="progress" role="progressbar" aria-label="Animated striped example" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100">

                                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-danger" id="user" style="width: <?php echo ($stnum) ?>%;"><?php echo ($stnum) ?>%</div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 d-flex justify-content-center align-items-center">
                    <div class="col-10  d-flex justify-content-center align-items-center admchacardsecbody">
                        <div class="col-12 row d-flex flex-column flex-lg-row justify-content-center align-items-center gap-2">
                            <div class="col-12 col-lg-2">
                                <button class="btn btn-outline-dark col-12" data-bs-toggle="modal" data-bs-target="#QtyProModel">Qty of Product</button>
                            </div>
                            <div class="col-12 col-lg-2">
                                <button class="btn btn-outline-dark col-12" data-bs-toggle="modal" data-bs-target="#CateProModel">Category of Product</button>
                            </div>
                            <div class="col-12 col-lg-2">
                                <button class="btn btn-outline-dark col-12" data-bs-toggle="modal" data-bs-target="#BrandProModel">Brand of Product</button>
                            </div>
                            <div class="col-12 col-lg-2">
                                <button class="btn btn-outline-dark col-12" data-bs-toggle="modal" data-bs-target="#DateProModel">Color of Product</button>
                            </div>
                            <div class="col-12 col-lg-2">
                                <button class="btn btn-outline-dark col-12" data-bs-toggle="modal" data-bs-target="#locatiModel">Most Location</button>
                            </div>
                            <div class="col-12 col-lg-2">
                                <button class="btn btn-outline-dark col-12" data-bs-toggle="modal" data-bs-target="#TopSelModel">Top Seller</button>
                            </div>
                            <div class="col-12 col-lg-2">
                                <button class="btn btn-outline-dark col-12" data-bs-toggle="modal" data-bs-target="#TopUsModel">Top User</button>
                            </div>

                        </div>
                    </div>
                </div>
            </div>


            <!-- Qty Of the Products -->
            <div class="modal fade" id="QtyProModel" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-xl modal-fullscreen-md-down">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="staticBackdropLabel">Quantity Of Products </h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="col-12 col-lg-8 d-flex justify-content-center align-items-center">
                                <canvas id="LoadePrdoqty"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>


            <!-- Category Of the Products -->
            <div class="modal fade" id="CateProModel" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-xl modal-fullscreen-md-down">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="staticBackdropLabel">Category Of the Products</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="col-12 d-flex justify-content-center align-items-center">
                                <div class="col-12 col-lg-8 d-flex justify-content-center align-items-center">
                                    <canvas id="LoadeCte"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Date Of the Products -->
            <div class="modal fade" id="DateProModel" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-xl modal-fullscreen-md-down">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="staticBackdropLabel">Color Of Products</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="col-12 col-lg-8 d-flex justify-content-center align-items-center">
                                <canvas id="LoadeDate"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>



            <!-- Top Seller -->
            <div class="modal fade" id="TopSelModel" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-xl modal-fullscreen-md-down">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="staticBackdropLabel">Top Seller</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="col-12 d-flex justify-content-center align-items-center">
                                <div class="col-12 col-lg-8 d-flex justify-content-center align-items-center">
                                    <canvas id="LoadeSelle"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            </div>


            <!-- Top User -->
            <div class="modal fade" id="TopUsModel" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-xl modal-fullscreen-md-down">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="staticBackdropLabel">Top User</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="col-12 d-flex justify-content-center align-items-center">
                                <div class="col-12 col-lg-8 d-flex justify-content-center align-items-center">
                                    <canvas id="LoadeUse"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Brands Of Prducts -->
            <div class="modal fade" id="BrandProModel" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-xl modal-fullscreen-md-down">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="staticBackdropLabel">Brands Products</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="col-12 d-flex justify-content-center align-items-center">
                                <div class="col-12 col-lg-8 d-flex justify-content-center align-items-center">
                                    <canvas id="LoadeBrands"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Most Location -->
            <div class="modal fade" id="locatiModel" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-xl modal-fullscreen-md-down">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="staticBackdropLabel">Most Location</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="col-12 d-flex justify-content-center align-items-center">
                                <div class="col-12 col-lg-8 d-flex justify-content-center align-items-center">
                                    <canvas id="LoadeProvi"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>





        </section>
        <style>
            .admin-dash-sec {
                background-image: url("img/background/adminpanelbg.jpg");
                background-repeat: no-repeat;
                background-size: cover;
            }
        </style>
        <script src="js/script.js"></script>
        <script src="js/framwork/bootstrap.bundle.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    </body>

    </html>

<?php
} else {

?>
    <script>
        window.location = "AdminSignin.php";
    </script>
<?php
}

?>