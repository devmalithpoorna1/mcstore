<?php
include "connection.php";
session_start();
if (isset($_SESSION["user"])) {
    $_SESSION["user"]["id"];
    if (!isset($_GET["CateorysProducts"]) || empty($_GET["CateorysProducts"])) {
        header("Location:home.php");
    }
    $Cateproductsid = $_GET["CateorysProducts"];

    $result = Database::search("SELECT * FROM `category` WHERE `cat_id`='$Cateproductsid'");
    if ($result->num_rows < 1) {

?>
        <script>
            alert("Category Not Found");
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
        <title> <?php echo ($row["cat_name"]) ?> | MC STORE</title>

        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="css/framework/bootstrap.min.css">
    </head>

    <body>

        <?php
        include "header.php";
        ?>
        <section class="singlecatesectin">
            <div class="singlecatesecsecbody">

                <div class="col-12 d-flex flex-column">


                    <div class="col-12 d-flex justify-content-center align-items-center mb-3">
                        <div class="col-11 d-flex  mt-3">
                            <div class="col-12 d-flex gap-4 justify-content-center align-items-center">
                                <div class="col-4 col-lg-2 d-flex justify-content-center align-items-center">
                                    <div class="col-12">
                                        <img src="<?php echo ($row["cat_img"]) ?> " alt="" class="col-12 rounded-3">
                                    </div>
                                </div>
                                <div class="col-7 col-lg-8 d-flex justify-content-center align-items-center">
                                    <div class="col-12 border border-dark p-2 rounded-4 d-flex justify-content-center align-items-center catebannerbody">
                                        <div class="col-10 d-flex justify-content-center align-items-center">
                                            <h2 class=" catebannh2"><?php echo ($row["cat_name"]) ?> </h2>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-12 mt-2 d-flex justify-content-center align-items-center ">
                        <div class="col-10 d-flex justify-content-center align-items-center cateproduloadbody p-2 border border-secondary rounded-3">
                            <div class="col-12 d-flex justify-content-center align-items-center">
                                <div class="row d-flex justify-content-center align-items-center gap-2">
                                    <?php


                                    $rs2 = Database::search("SELECT * FROM  `stock_product_details` WHERE `admin_status`='1' AND `prdocut_status`='1' AND `product_type`='1' AND `cat_id`='$Cateproductsid'  ORDER BY `stock_product_details`.`stock_id` DESC");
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
        include "footer.php";
        ?>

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

        <script src="js/script.js"></script>
        <script src="js/framwork/bootstrap.bundle.js"></script>
    </body>

    </html>
<?php
} else {
    header("Location:Signin.php");
}
