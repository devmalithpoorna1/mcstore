<?php

include "connection.php";
session_start();
if (isset($_SESSION["user"])) {
    $_SESSION["user"]["id"];
    $usearsearch = "";
    if (isset($_GET["usearsearch"])) {
        $usearsearch = $_GET["usearsearch"];
    }


?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title> <?php echo ($usearsearch)  ?> | MC STORE</title>

        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="css/framework/bootstrap.min.css">
    </head>

    <body onload="usearsearch(1);">

        <?php include "header.php" ?>

        <section class="usersearchmainsec">
            <div class="usersearchsecsec">
                <div class="col-12 d-flex flex-column min-vh-100">

                    <!-- search -->
                    <form method="GET" action="search.php" class="homesearchbody d-flex justify-content-center align-items-center" style="margin-top: 110px;">
                        <div class="col-12 d-flex justify-content-center align-items-center">
                            <div class="col-11 col-lg-5">
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control rounded-start-pill d-inline-flex focus-ring focus-ring-light py-1 px-2 fw-bolder  border border-1 border-primary" value="<?php echo ($usearsearch) ?>" name="usearsearch" id="usearsearch" placeholder="Search Product" aria-label="Search Product" aria-describedby="button-addon2">
                                    <button class="btn btn-outline-primary rounded-end-pill " type="submit" id="button-addon2">Search</button>
                                </div>
                            </div>
                        </div>
                    </form>




                    <div class="col-12 d-flex justify-content-center align-content-center flex-column" id="UseRSearchData">

                        <!-- Advanse Search -->


                        <div class="col-12 adanssearchbody justify-content-center align-content-center">
                            <div class="col-12 mb-1 d-flex justify-content-center align-items-center">
                                <h4 class="fw-bold text-secondary">Advance Search</h4>
                            </div>
                            <div class="row col-12 d-flex  flex-lg-row justify-content-center align-items-center p-1 gap-2">
                                <div class="col-5 col-lg-2 d-flex justify-content-center align-items-center mb-2">
                                    <select name="" id="" class="form-select border-primary">
                                        <option value="0">Select Category</option>
                                        <?php
                                        $rs = Database::search("SELECT * FROM `category`");
                                        $num = $rs->num_rows;
                                        for ($x = 0; $x < $num; $x++) {
                                            $d = $rs->fetch_assoc();
                                        ?>
                                            <option value="<?php echo ($d["cat_id"]); ?>"><?php echo ($d["cat_name"]); ?></option>

                                        <?php
                                        }
                                        ?>

                                    </select>
                                </div>
                                <div class="col-5 col-lg-2 d-flex justify-content-center align-items-center mb-2">
                                    <select name="" id="" class="form-select border-primary">
                                        <option value="0">Select Brand</option>
                                        <?php
                                        $rs = Database::search("SELECT * FROM `brand`");
                                        $num = $rs->num_rows;
                                        for ($x = 0; $x < $num; $x++) {
                                            $d = $rs->fetch_assoc();
                                        ?>
                                            <option value="<?php echo ($d["brand_id"]); ?>"><?php echo ($d["brand_name"]); ?></option>

                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-5 col-lg-2 d-flex justify-content-center align-items-center mb-2">
                                    <select name="" id="" class="form-select border-primary">
                                        <option value="0">Select Color</option>
                                        <?php
                                        $rs = Database::search("SELECT * FROM `color`");
                                        $num = $rs->num_rows;
                                        for ($x = 0; $x < $num; $x++) {
                                            $d = $rs->fetch_assoc();
                                        ?>
                                            <option value="<?php echo ($d["color_id"]); ?>"><?php echo ($d["color_name"]); ?></option>

                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-5 col-lg-2 d-flex justify-content-center align-items-center mb-2">
                                    <select name="" id="" class="form-select border-primary">
                                        <option value="0">Select Size</option>
                                        <?php
                                        $rs = Database::search("SELECT * FROM `size`");
                                        $num = $rs->num_rows;
                                        for ($x = 0; $x < $num; $x++) {
                                            $d = $rs->fetch_assoc();
                                        ?>
                                            <option value="<?php echo ($d["size_id"]); ?>"><?php echo ($d["size_name"]); ?></option>

                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-10 col-lg-2 d-flex justify-content-center align-items-center mb-2">
                                    <select name="" id="" class="form-select border-primary">
                                        <option value="0">Select Version</option>
                                        <?php
                                        $rs = Database::search("SELECT * FROM `version`");
                                        $num = $rs->num_rows;
                                        for ($x = 0; $x < $num; $x++) {
                                            $d = $rs->fetch_assoc();
                                        ?>
                                            <option value="<?php echo ($d["vers_id"]); ?>"><?php echo ($d["ver_name"]); ?></option>

                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>

                            </div>

                            <div class=" row col-12 d-flex flex-lg-row justify-content-center align-items-center gap-2 ">
                                <div class="col-5 col-lg-2">
                                    <input type="number" class="form-control border-primary" id="" placeholder="Min Price">
                                </div>
                                <div class="col-5 col-lg-2">
                                    <input type="number" class="form-control border-primary" id="" placeholder="Max Price">
                                </div>
                                <div class="col-10 col-lg-2">
                                    <button class="btn btn-outline-primary col-12 fw-bold">Search</button>
                                </div>
                            </div>
                        </div>

                        
                        <div class="searchproductloade col-12 d-flex justify-content-center align-items-center p-1 mt-1">
                            <div class="col-11 usesearprod d-flex justify-content-center align-items-center p-2">
                                <div class="col-12 d-flex justify-content-center align-items-center">
                                    <div class="row col-12 d-flex justify-content-center align-items-center gap-2 mt-2">


                                        <a href="#" class="card homeprocard img-thumbnail border-dark mb-1 text-decoration-none">
                                            <div class="card-body">
                                                <div class="col-12 p-1">
                                                    <img src="img/sitelogo/MC-LOGO.jpg" alt="" class="col-12 rounded-3">
                                                </div>
                                                <div class="col-12 d-flex justify-content-center align-items-center">
                                                    <h5 class="text-start text-primary-emphasis">
                                                        Vivo Y36
                                                    </h5>
                                                </div>
                                                <div class="col-12 d-flex justify-content-start align-items-center rounded-1">
                                                    <h5 class="text-start text-dark">RS:
                                                        76000
                                                    </h5>
                                                </div>
                                            </div>
                                        </a>


                                    </div>
                                </div>
                            </div>
                        </div>



                    </div>
                </div>
            </div>
        </section>

        <?php include "footer.php"  ?>

    </body>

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

    <script src="js/framwork/bootstrap.bundle.js"></script>
    <script src="js/script.js"></script>
    </body>

    </html>
<?php
} else {
    header("Location:Signin.php");
}
