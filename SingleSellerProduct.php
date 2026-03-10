<?php

include "connection.php";
session_start();
if (isset($_SESSION["user"])) {
    $userid = $_SESSION["user"]["id"];

    if (!isset($_GET["SelleProduct"]) || empty($_GET["SelleProduct"])) {
        header("Location:home.php");
    }
    $sellerid = $_GET["SelleProduct"];

    $result = Database::search("SELECT * FROM `seller` WHERE `seller_id`='$sellerid'");
    if ($result->num_rows < 1) {

?>
        <script>
            alert("Seller Not Found");
            window.location = "home.php";
        </script>
    <?php
    }
    $row = $result->fetch_assoc();
    ?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title> <?php echo ($row["shop_name"]) ?> | MC STORE</title>

        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="css/responsive.css">
        <link rel="stylesheet" href="css/framework/bootstrap.min.css">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    </head>

    <body>

        <?php include "header.php";  ?>
        <?php
        // $bandrs = Database::search("SELECT * FROM `se`")
        if ($row["status"] == '0') {
        ?>
            <section class="deisselle" id="deisselle">
                <img src="img/site-img/sitesecimg/blocked.jpg" alt="" class="disigm fa-fade">
                <h3 class="dish3">This Seller is Banned</h3>
            </section>
            <section class="singleselleprdomainsec">
                <div class="sinselprosecsec">
                    <div class="col-12 d-flex flex-column p-1 align-items-center">


                        <div class="col-12 d-flex justify-content-center align-items-center mb-2" style="margin-top: 110px;">
                            <div class="col-10 d-flex justify-content-around align-items-center sellprobanne">
                                <div class="col-3 col-lg-1 col-md-2 d-flex justify-content-center align-items-center">
                                    <div class="col-12 d-flex justify-content-center align-items-center">
                                        <img src="<?php echo ($row["shop_img"])  ?>" alt="" class="col-12 " style="border-radius: 100px; border: 3px solid #003cff78;">
                                    </div>
                                </div>
                                <div class="col-8 d-flex flex-column justify-content-center align-items-center">
                                    <div class="col-12 d-flex justify-content-center align-items-center">
                                        <h3 class="singsebannh3"><?php echo ($row["shop_name"])  ?></h3>
                                    </div>
                                    <div class="col-12 d-none">
                                        <input type="text" class="" id="usersellerid" value="<?php echo ($row["seller_id"])  ?>">
                                    </div>
                                    <div class="col-11 col-lg-7 d-flex justify-content-center align-items-center mb-2">
                                        <div class="col-12 d-flex flex-column flex-lg-row justify-content-center align-items-center gap-2">
                                            <div class="col-12 col-lg-4 d-flex justify-content-center align-items-center">

                                                <?php
                                                $result2 = Database::search("SELECT * FROM `follow` WHERE `user_id`='$userid' AND `follow_seller_id`='$sellerid'");
                                                $numb = $result2->num_rows;

                                                if ($numb > 0) {
                                                    $data = $result2->fetch_assoc();
                                                ?>
                                                    <button class="btn btn-outline-danger col-12 fw-bold" onclick="Unusefollow(<?php echo ($_SESSION['user']['id']) ?>);"><i class="fa-solid fa-trash-can mx-1"></i>UnFollow</button>
                                                <?php
                                                } else {
                                                ?>
                                                    <button class="btn btn-outline-primary col-12 fw-bold" onclick="usefollow(<?php echo ($_SESSION['user']['id']) ?>);"><i class="fa-solid fa-user-plus mx-1"></i>Follow</button>
                                                <?php
                                                }
                                                ?>
                                            </div>
                                            <div class="col-12 col-lg-4 d-flex justify-content-center align-items-center">

                                                <?php
                                                $result2 = Database::search("SELECT * FROM `report` WHERE `user_id`='$userid' AND `seller_id`='$sellerid'");
                                                $numb = $result2->num_rows;

                                                if ($numb > 0) {
                                                    $data = $result2->fetch_assoc();
                                                ?>
                                                    <button class="btn btn-danger col-12 fw-bold" disabled><i class="fa-solid fa-flag mx-1"></i>Reported</button>
                                                <?php
                                                } else {
                                                ?>
                                                    <button class="btn btn-outline-danger col-12 fw-bold" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staticBackdrop"><i class="fa-solid fa-flag mx-1"></i>Report</button>
                                                <?php
                                                }
                                                ?>
                                            </div>
                                            <div class="col-12 col-lg-4 d-flex justify-content-center align-items-center">
                                                <button class="btn btn-outline-success col-12 fw-bold"><i class="fa-solid fa-message mx-1"></i>Messege</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <!--Report Modal -->
                        <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="staticBackdropLabel">Seller Reporting</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="col-12 d-flex flex-column justify-content-center align-items-center">
                                            <div class="col-12 mb-2">
                                                <label for="" class="form-label">Reason for reporting </label>
                                                <textarea name="" id="Reportex" class="form-control border border-2 border-primary" rows="1"></textarea>
                                            </div>
                                            <div class="col-12 mb-2">
                                                <label for="" class="form-label">Image </label>
                                                <input type="file" id="reporimg" class="form-control border border-2 border-primary">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        <button type="button" class="btn btn-primary" onclick="SellReported(<?php echo ($_SESSION['user']['id']) ?>, <?php echo ($row['seller_id']) ?>);">Reported</button>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="col-12 d-flex justify-content-center align-items-center">
                            <div class="col-11 d-flex justify-content-center align-items-center">
                                <div class="col-12">
                                    <div class="row gap-2 col-12 justify-content-center align-items-center" id="SingleSelleProduct">
                                        <?php


                                        $rs2 = Database::search("SELECT * FROM  `stock_product_details` WHERE `admin_status`='1' AND `prdocut_status`='1' AND `product_type`='1' AND `seller_id`='$sellerid'  ORDER BY `stock_product_details`.`stock_id` DESC");
                                        $num2 = $rs2->num_rows;
                                        for ($x = 0; $x < $num2; $x++) {
                                            $row2 = $rs2->fetch_assoc();

                                        ?>


                                            <a href="ProductSingelView.php?products=<?php echo ($row2["stock_id"]); ?>" class="card homeprocard img-thumbnail border-dark mb-1 text-decoration-none">
                                                <div class="card-body">
                                                    <div class="col-12 p-1">
                                                        <img src="<?php echo ($row2["prodimg"]); ?>" alt="" class="col-12 rounded-3">
                                                    </div>
                                                    <div class="col-12 d-flex justify-content-center align-items-center">
                                                        <h5 class="text-start text-primary-emphasis"><?php echo ($row2["name"]) ?></h5>
                                                    </div>
                                                    <div class="col-12 d-flex justify-content-start align-items-center rounded-1">
                                                        <h5 class="text-start text-dark">RS:<?php echo ($row2["price"]) ?></h5>
                                                    </div>
                                                </div>
                                            </a>


                                        <?php
                                        }

                                        ?>

                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>
        <?php
        } else {
        ?>
            <section class="singleselleprdomainsec">
                <div class="sinselprosecsec">
                    <div class="col-12 d-flex flex-column p-1 align-items-center">


                        <div class="col-12 d-flex justify-content-center align-items-center mb-2" style="margin-top: 110px;">
                            <div class="col-10 d-flex justify-content-around align-items-center sellprobanne">
                                <div class="col-3 col-lg-1 col-md-2 d-flex justify-content-center align-items-center">
                                    <div class="col-12 d-flex justify-content-center align-items-center">
                                        <img src="<?php echo ($row["shop_img"])  ?>" alt="" class="col-12 " style="border-radius: 100px; border: 3px solid #003cff78;">
                                    </div>
                                </div>
                                <div class="col-8 d-flex flex-column justify-content-center align-items-center">
                                    <div class="col-12 d-flex justify-content-center align-items-center">
                                        <h3 class="singsebannh3"><?php echo ($row["shop_name"])  ?></h3>
                                    </div>
                                    <div class="col-12 d-none">
                                        <input type="text" class="" id="usersellerid" value="<?php echo ($row["seller_id"])  ?>">
                                    </div>
                                    <div class="col-11 col-lg-7 d-flex justify-content-center align-items-center mb-2">
                                        <div class="col-12 d-flex flex-column flex-lg-row justify-content-center align-items-center gap-2">
                                            <div class="col-12 col-lg-4 d-flex justify-content-center align-items-center">

                                                <?php
                                                $result2 = Database::search("SELECT * FROM `follow` WHERE `user_id`='$userid' AND `follow_seller_id`='$sellerid'");
                                                $numb = $result2->num_rows;

                                                if ($numb > 0) {
                                                    $data = $result2->fetch_assoc();
                                                ?>
                                                    <button class="btn btn-outline-danger col-12 fw-bold" onclick="Unusefollow(<?php echo ($_SESSION['user']['id']) ?>);"><i class="fa-solid fa-trash-can mx-1"></i>UnFollow</button>
                                                <?php
                                                } else {
                                                ?>
                                                    <button class="btn btn-outline-primary col-12 fw-bold" onclick="usefollow(<?php echo ($_SESSION['user']['id']) ?>);"><i class="fa-solid fa-user-plus mx-1"></i>Follow</button>
                                                <?php
                                                }
                                                ?>
                                            </div>
                                            <div class="col-12 col-lg-4 d-flex justify-content-center align-items-center">

                                                <?php
                                                $result2 = Database::search("SELECT * FROM `report` WHERE `user_id`='$userid' AND `seller_id`='$sellerid'");
                                                $numb = $result2->num_rows;

                                                if ($numb > 0) {
                                                    $data = $result2->fetch_assoc();
                                                ?>
                                                    <button class="btn btn-danger col-12 fw-bold" disabled><i class="fa-solid fa-flag mx-1"></i>Reported</button>
                                                <?php
                                                } else {
                                                ?>
                                                    <button class="btn btn-outline-danger col-12 fw-bold" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staticBackdrop"><i class="fa-solid fa-flag mx-1"></i>Report</button>
                                                <?php
                                                }
                                                ?>
                                            </div>
                                            <div class="col-12 col-lg-4 d-flex justify-content-center align-items-center">
                                                <button class="btn btn-outline-success col-12 fw-bold"><i class="fa-solid fa-message mx-1"></i>Messege</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <!--Report Modal -->
                        <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="staticBackdropLabel">Seller Reporting</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="col-12 d-flex flex-column justify-content-center align-items-center">
                                            <div class="col-12 mb-2">
                                                <label for="" class="form-label">Reason for reporting </label>
                                                <textarea name="" id="Reportex" class="form-control border border-2 border-primary" rows="1"></textarea>
                                            </div>
                                            <div class="col-12 mb-2">
                                                <label for="" class="form-label">Image </label>
                                                <input type="file" id="reporimg" class="form-control border border-2 border-primary">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        <button type="button" class="btn btn-primary" onclick="SellReported(<?php echo ($_SESSION['user']['id']) ?>, <?php echo ($row['seller_id']) ?>);">Reported</button>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="col-12 d-flex justify-content-center align-items-center">
                            <div class="col-11 d-flex justify-content-center align-items-center">
                                <div class="col-12">
                                    <div class="row gap-2 col-12 justify-content-center align-items-center" id="SingleSelleProduct">
                                        <?php


                                        $rs2 = Database::search("SELECT * FROM  `stock_product_details` WHERE `admin_status`='1' AND `prdocut_status`='1' AND `product_type`='1' AND `seller_id`='$sellerid'  ORDER BY `stock_product_details`.`stock_id` DESC");
                                        $num2 = $rs2->num_rows;
                                        for ($x = 0; $x < $num2; $x++) {
                                            $row2 = $rs2->fetch_assoc();

                                        ?>


                                            <a href="ProductSingelView.php?products=<?php echo ($row2["stock_id"]); ?>" class="card homeprocard img-thumbnail border-dark mb-1 text-decoration-none">
                                                <div class="card-body">
                                                    <div class="col-12 p-1">
                                                        <img src="<?php echo ($row2["prodimg"]); ?>" alt="" class="col-12 rounded-3">
                                                    </div>
                                                    <div class="col-12 d-flex justify-content-center align-items-center">
                                                        <h5 class="text-start text-primary-emphasis"><?php echo ($row2["name"]) ?></h5>
                                                    </div>
                                                    <div class="col-12 d-flex justify-content-start align-items-center rounded-1">
                                                        <h5 class="text-start text-dark">RS:<?php echo ($row2["price"]) ?></h5>
                                                    </div>
                                                </div>
                                            </a>


                                        <?php
                                        }

                                        ?>

                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>


        <?php
        }
        ?>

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
    header("Location:signin.php");
}
?>