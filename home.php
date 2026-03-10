<?php

include "connection.php";
session_start();
if (isset($_SESSION["user"])) {
    $_SESSION["user"]["id"];
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HOME | MC STORE</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="css/framework/bootstrap.min.css">
    <link rel="stylesheet" href="css/framework/swiper-bundle.min.css">

</head>

<body onload="HomeProduct(1);">
    <?php include "header.php"; ?>



    <section class="">

        <form method="GET" action="search.php" class="homesearchbody d-flex justify-content-center align-items-center" style="margin-top: 110px;">
            <div class="col-12 d-flex justify-content-center align-items-center">
                <div class="col-11 col-lg-5">
                    <div class="input-group mb-3">
                        <input type="text" class="form-control border border-1 border-primary rounded-start-pill d-inline-flex focus-ring focus-ring-light py-1 px-2 fw-bolder" name="usearsearch" placeholder="Search Product" aria-label="Search Product" aria-describedby="button-addon2">
                        <button class="btn btn-outline-primary rounded-end-pill " type="submit" id="button-addon2">Search</button>
                    </div>
                </div>
            </div>
        </form>


        <div class="homecursolbody d-flex justify-content-center align-items-lg-center p-0 p-lg-5 flex-column">
            <div class="col-12 d-flex justify-content-center align-items-lg-center mt-3 mt-lg-0 p-0 p-lg-1 mb-4">
                <div class="col-12 col-lg-10">
                    <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="img/site-img/cursol/1cursol.png" class="d-block w-100 rounded-2" alt="...">
                            </div>
                            <div class="carousel-item">
                                <img src="img/site-img/cursol/2cursol.png" class="d-block w-100 rounded-2" alt="...">
                            </div>
                            <div class="carousel-item">
                                <img src="img/site-img/cursol/3cursol.png" class="d-block w-100 rounded-2" alt="...">
                            </div>
                            <div class="carousel-item">
                                <img src="img/site-img/cursol/4cursol.png" class="d-block w-100 rounded-2" alt="...">
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-12 mb-2 d-flex flex-column justify-content-center align-items-center">
                <div class="col-12 d-flex justify-content-center align-items-center">
                    <div>
                        <hr class="divider">
                    </div>
                    <h2 class="homecate">Categorys</h2>
                </div>

            </div>

            <section id="clients" class="clients">
                <div class="container" data-aos="zoom-out">
                    <div class="clients-slider swiper">
                        <div class="swiper-wrapper align-items-center">
                            <?php
                            $rs = Database::search("SELECT * FROM `category`");
                            $num = $rs->num_rows;
                            for ($x = 0; $x < $num; $x++) {
                                $d = $rs->fetch_assoc();
                            ?>
                                <a class="swiper-slide text-decoration-none" href="SingleCategoryViews.php?CateorysProducts=<?php echo ($d["cat_id"]); ?>">

                                    <div class="col-12  h-50 card-body p-1 border border-primary img-thumbnail  catecard">

                                        <div class="col-12 d-none">
                                            <input class="form-control" type="text" value="<?php echo ($d["cat_id"]); ?>" disabled>
                                        </div>
                                        <div class="col-12 mb-2 h-25">
                                            <img src="<?php echo ($d["cat_img"]); ?>" alt="" class="w-100 h-100 rounded-1">
                                        </div>
                                        <div class="col-12 d-flex justify-content-center align-items-center">
                                            <h4><?php echo ($d["cat_name"]); ?></h4>
                                        </div>

                                    </div>
                                </a>

                            <?php
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </section>


    <section class="home-prduct mb-3">
        <div class="col-12 d-flex flex-column justify-content-center align-items-center">
            <div class="col-12 mt-4 mb-2 d-flex justify-content-center align-items-center">
                <h2 class="homecate">All Products</h2>
            </div>
            <div class="col-12 d-flex justify-content-center align-items-center d-flex  mt-2">
                <div class="col-11 d-flex justify-content-center align-items-center">
                    <div class="row gap-2 col-12 d-flex justify-content-center align-items-center" id="HomeProductData">

                        <!-- <?php

                                $rs = Database::search("SELECT * FROM  `stock_product_details` WHERE `admin_status`='1' AND `prdocut_status`='1' AND `product_type`='1' AND `status`='1' ORDER BY `stock_product_details`.`stock_id` DESC ");
                                $num = $rs->num_rows;

                                for ($x = 0; $x < $num; $x++) {
                                    $row = $rs->fetch_assoc();

                                ?> -->


                        <!-- <a href="ProductSingelView.php?products=<?php echo ($row["stock_id"]); ?>" class="card homeprocard img-thumbnail border-dark mb-1 text-decoration-none">
                                <div class="card-body">
                                    <div class="col-12 p-1">
                                        <img src="<?php echo ($row["prodimg"]); ?>" alt="" class="col-12 rounded-3">
                                    </div>
                                    <div class="col-12 d-flex justify-content-center align-items-center">
                                        <h5 class="text-start text-primary-emphasis"><?php echo ($row["name"]) ?></h5>
                                    </div>
                                    <div class="col-12 d-flex justify-content-start align-items-center rounded-1">
                                        <h5 class="text-start text-dark">RS:<?php echo ($row["price"]) ?></h5>
                                    </div>
                                </div>
                            </a>
 -->

                        <!-- <?php
                                }

                                ?> -->


                    </div>
                </div>
            </div>




        </div>
    </section>
    <?php include "footer.php"; ?>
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
             box-shadow: 6px 6px 10px #333;
            }
        }
    </style>

    <script src="js/script.js"></script>
    <script src="js/category.js"></script>
    <script src="js/framwork/swiper-bundle.min.js"></script>
    <script src="js/framwork/bootstrap.bundle.js"></script>
</body>

</html>
<?php
} else {
    header("Location:signin.php");
}
?>
