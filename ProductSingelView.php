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


    if (!isset($_GET["products"]) || empty($_GET["products"])) {
        header("Location:home.php");
    }
    $productsid = $_GET["products"];

    $result = Database::search("SELECT * FROM `stock_product_details` WHERE `stock_id`='$productsid'");
    if ($result->num_rows < 1) {
?>
        <script>
            alert("Product Not Found");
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
        <title><?php echo ($row["name"]) ?> | MC Store</title>

        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="css/responsive.css">
        <link rel="stylesheet" href="css/responsive.css">

        <link rel="stylesheet" href="css/framework/bootstrap.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    </head>

    <body onload="SingleRiview(1); SingleProduct(1)">

        <?php
        include "header.php";
        ?>

        <section class="single-pro-sec">
            <div class="col-12 singleprosecondsec ">

                <div class="col-12 min-vh-100 d-flex flex-column justify-content-center align-items-center">

                    <div class="col-12 col-md-12 col-lg-10  singleprdobody rounded-4  d-flex flex-column flex-lg-row justify-content-around align-items-center card card-body">


                        <div class="col-7 col-md-5 col-sm-11 col-lg-4 singleimgbody rounded-4 justify-content-center align-items-center">
                            <img src="<?php echo ($row["prodimg"]) ?>" alt="" class="col-12 rounded-3 border border-primary">
                        </div>
                        <div class="col-12 col-lg-5  singleimgbody rounded-4 justify-content-center align-items-center mt-4">
                            <div class="col-12 d-flex flex-column justify-content-center align-items-center">
                                <div class="col-12 d-flex justify-content-center align-items-center">
                                    <div class="col-10 d-flex d-flex justify-content-end align-content-center text-danger">
                                        <i class="fa-regular fa-heart text-center mx-1"></i>

                                    </div>
                                    <?php
                                    $wcountrs = Database::search("SELECT * FROM `wishlist` WHERE `stock_id`='".$row["stock_id"]."'");
                                    $wcnum = $wcountrs->num_rows;
                                    ?>
                                    <div class="col-2 d-flex d-flex justify-content-start align-content-center text-danger">
                                        <h6 class="text-center"><?php echo($wcnum); ?></h6>

                                    </div>
                                </div>
                                <div class="col-12 d-flex justify-content-center justify-content-lg-start">
                                    <h3 class="fw-bold"><?php echo ($row["name"]) ?></h3>
                                </div>
                                <div class="col-12 d-flex justify-content-center align-content-center">
                                    <div class="col-12  d-flex justify-content-center justify-content-lg-start">
                                        <h6 class=""><?php echo ($row["cat_name"]) ?> | </h6>
                                        <h6 class=""> <?php echo ($row["brand_name"]) ?></h6>
                                    </div>
                                </div>
                                <div class="col-12  d-flex  justify-content-center justify-content-lg-start">
                                    <h3 class=""> RS. <span class=""><?php echo ($row["price"]) ?>.00</span></h3>
                                </div>
                                <div class="col-12   d-flex flex-column justify-content-center justify-content-lg-start align-items-center align-items-lg-start">
                                    <div class="col-12 col-lg-4  d-flex justify-content-center justify-content-lg-start">
                                        <?php

                                        if ($row["qty"] > 0) {
                                        ?>
                                            <h5 class=""><?php echo ($row["qty"]) ?> Avalable</h5>
                                        <?php
                                        } else {
                                        ?>
                                            <h5 class="text-danger fw-bold"> Out Of Stock</h5>
                                        <?php
                                        }
                                        ?>

                                    </div>
                                    <div class="col-6 col-lg-3 d-flex gap-1 mb-1">
                                        <input type="text" class="form-control focus-ring focus-ring-light text-center" id="qty" placeholder="Qty" value="1">
                                    </div>
                                </div>
                                <div class="col-12  flex-column flex-lg-row d-flex gap-2 mb-3  d-flex justify-content-center justify-content-lg-start align-items-center align-items-lg-start">
                                    <div class="col-11 col-lg-4 d-flex justify-content-center align-items-center">
                                        <button class="btn btn-primary col-12 fw-bold" onclick="BuyNow(<?php echo ($row['stock_id']) ?> ,<?php echo ($user['id']) ?>)"><i class="fa-solid fa-bag-shopping mx-1"></i>Buy Now</button>
                                    </div>
                                    <div class="col-11 col-lg-4 d-flex justify-content-center align-items-center">
                                        <?php
                                        $result2 = Database::search("SELECT * FROM `cart` WHERE `user_id`='$userid' AND `stock_id`='$productsid'");
                                        $numb = $result2->num_rows;

                                        if ($numb > 0) {
                                            $data = $result2->fetch_assoc();
                                        ?>
                                            <button class="btn btn-warning col-12 fw-bold" onclick="RemoveToCart(<?php echo ($row['stock_id']) ?> ,<?php echo ($user['id']) ?>);">
                                                <i class="fa-solid fa-trash mx-1"></i>Remove Cart</button>
                                        <?php
                                        } else {
                                        ?>
                                            <button class="btn btn-warning col-12 fw-bold" onclick="AddToCart(<?php echo ($row['stock_id']) ?> , <?php echo ($user['id']) ?>);">
                                                <i class=" fa-solid fa-cart-shopping mx-1"></i>Add Cart</button>
                                        <?php
                                        }
                                        ?>


                                    </div>
                                    <div class="col-6 col-lg-1 d-flex justify-content-center align-items-center">
                                        <?php
                                        $result3 = Database::search("SELECT * FROM `wishlist` WHERE `user_id`='$userid' AND `stock_id`='$productsid'");
                                        $numbwhi = $result3->num_rows;

                                        if ($numbwhi > 0) {
                                            $datawish = $result3->fetch_assoc();
                                        ?>
                                            <button class="btn btn-danger col-12 fw-bold d-flex justify-content-center" onclick="rmwhishlisadd(<?php echo ($row['stock_id']) ?> , <?php echo ($user['id']) ?>);"><i class=" fa-regular fa-heart p-1"></i></button>
                                        <?php
                                        } else {
                                        ?>
                                            <button class="btn btn-outline-danger col-12 fw-bold d-flex justify-content-center" onclick="whishlisadd(<?php echo ($row['stock_id']) ?> , <?php echo ($user['id']) ?>);"><i class=" fa-regular fa-heart p-1"></i></button>
                                        <?php
                                        }
                                        ?>


                                    </div>
                                </div>
                                <div class="col-12 d-none">
                                    <input type="number" class="form-control " id="sinselid" value="<?php echo ($row["seller_id"]) ?>" disabled>
                                </div>
                                <a class="col-12 mt-2" href="SingleSellerProduct.php?SelleProduct=<?php echo ($row["seller_id"]); ?>">
                                    <div class="col-12 d-flex justify-content-center justify-content-lg-end align-items-center gap-3">
                                        <div class="col-1 rounded-5 d-flex justify-content-end">
                                            <img src="<?php echo ($row["shop_img"]) ?>" alt="" class="col-12 rounded-5 border border-primary">
                                        </div>
                                        <div class="d-flex justify-content-end">
                                            <h4 class="fw-bold"><?php echo ($row["shop_name"]) ?></h4>
                                        </div>
                                    </div>
                                </a>

                            </div>
                        </div>
                    </div>

                    <div class="col-12 mb-5  mt-4 d-flex justify-content-center align-items-center">

                        <div class="col-10 d-flex selprorvibx p-1 flex-column">

                            <div class="col-12 p-1 mb-3">
                                <h5 class="fw-bold">Feedback & Reviews</h5>
                            </div>
                            <div class="col-12 mb-3 mt-2">
                                <div class="col-12">
                                    <button class="btn btn-secondary" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#RatingMode">Add Reviews</button>
                                    <hr>
                                </div>
                            </div>
                            <div class="col-12 d-flex overflow-x-auto  p-2 ">
                                <div class="col-12 d-flex flex-column p-2 gap-2 flex-column-reverse" id="revieratingarea">



                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Rating Model -->

                    <div class="modal fade" id="RatingMode" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Add You Review And Rating </h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="text-primary"><?php echo ($user["first_name"] . "&nbsp" . $user["last_name"]) ?></label>
                                    </div>
                                    <div class="form-floating mb-3 d-none">
                                        <input type="email" class="form-control" id="userid" placeholder="name@example.com" disabled value="<?php echo ($user["id"]) ?>">
                                        <label for="floatingInput">User Name</label>
                                    </div>
                                    <div class="form-floating mb-3 d-none ">
                                        <input type="email" class="form-control" id="Stockid" placeholder="name@example.com" disabled value="<?php echo ($row["stock_id"]) ?>">
                                        <label for="floatingInput">stock</label>
                                    </div>
                                    <div class="form-floating mb-3">
                                        <textarea type="text" class="form-control border border-primary border-2" id="usercomme" placeholder="fgrugvnggfv"></textarea>
                                        <label for="floatingInput">Comment</label>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="button" class="btn btn-primary" onclick="sendreview();">Send
                                        Rview</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 mt-2 d-flex justify-content-center align-items-center mb-5">
                        <div class="col-10 selprodebx p-2 flex-column d-flex">
                            <div class="col-12 p-1 mb-4">
                                <h3 class="fw-bold fs-4">Product Deatils Of <?php echo ($row["name"]) ?></h3>
                            </div>
                            <div class="col-12 mt-3 d-flex flex-column flex-lg-row">
                                <div class="col-12 col-lg-5 flex-column">
                                    <div class="col-12 mb-2 d-flex">
                                        <h5 class="fs-6 fw-bold">Category</h5>
                                        <h5 class="fs-6"> &nbsp; -&nbsp;&nbsp;<?php echo ($row["cat_name"]) ?></h5>
                                    </div>
                                    <div class="col-12 mb-2 d-flex">
                                        <h5 class="fs-6 fw-bold">Brand</h5>
                                        <h5 class="fs-6"> &nbsp; -&nbsp;&nbsp;<?php echo ($row["brand_name"]) ?></h5>
                                    </div>
                                    <div class="col-12 mb-2 d-flex">
                                        <h5 class="fs-6 fw-bold">Color</h5>
                                        <h5 class="fs-6"> &nbsp; -&nbsp;&nbsp;<?php echo ($row["color_name"]) ?></h5>
                                    </div>
                                    <div class="col-12 mb-2 d-flex">
                                        <h5 class="fs-6 fw-bold">Size</h5>
                                        <h5 class="fs-6"> &nbsp; -&nbsp;&nbsp;<?php echo ($row["size_name"]) ?></h5>
                                    </div>
                                    <div class="col-12 mb-2 d-flex">
                                        <h5 class="fs-6 fw-bold">Version</h5>
                                        <h5 class="fs-6"> &nbsp; -&nbsp;&nbsp;<?php echo ($row["ver_name"]) ?></h5>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-5 flex-column">
                                    <div class="col-12 mb-2 d-flex">
                                        <h5 class="fs-6 fw-bold">Meterial</h5>
                                        <h5 class="fs-6"> &nbsp; -&nbsp;&nbsp;<?php echo ($row["meterial"]) ?></h5>
                                    </div>
                                    <div class="col-12 mb-2 d-flex">
                                        <h5 class="fs-6 fw-bold">Sub Version</h5>
                                        <h5 class="fs-6"> &nbsp; -&nbsp;&nbsp;<?php echo ($row["version"]) ?></h5>
                                    </div>
                                    <div class="col-12 mb-2 d-flex">
                                        <h5 class="fs-6 fw-bold">Capability</h5>
                                        <h5 class="fs-6"> &nbsp; -&nbsp;&nbsp;<?php echo ($row["capability"]) ?></h5>
                                    </div>

                                </div>
                            </div>

                            <hr>
                            <div class="col-12 mt-2 flex-column">

                                <div class="col-12 mb-2">
                                    <h4 class="text-secondary">Product Description</h4>
                                </div>
                                <div class="col-12 d-flex justify-content-center align-items-center mt-2 mb-3 flex-column">
                                    <div class="col-10 mb-2">
                                        <p class="fw-bold"><?php echo ($row["discription"]) ?></p>
                                    </div>
                                    <div class="col-12">
                                        <h6 class="fs-5 text-secondary">Sub Description</h6>
                                    </div>
                                    <div class="col-12 mb-2">
                                        <p class="text-primary"><?php echo ($row["subdes"]) ?></p>
                                    </div>

                                </div>
                                <div class="col-12">
                                    <div class="row gap-2 d-flex justify-content-center">

                                        <div class="col-12 col-lg-6">
                                            <img src="<?php echo ($row["subimg1"]) ?>" alt="" class="col-12 border border-dark rounded-2">
                                        </div>
                                        <div class="col-12 col-lg-3">
                                            <img src="<?php echo ($row["subimg2"]) ?>" alt="" class="col-12 border border-dark rounded-2">
                                        </div>
                                        <div class="col-12 col-lg-4">
                                            <img src="<?php echo ($row["subimg3"]) ?>" alt="" class="col-12 border border-dark rounded-2">
                                        </div>
                                        <div class="col-12 col-lg-4">
                                            <img src="<?php echo ($row["subimg4"]) ?>" alt="" class="col-12 border border-dark rounded-2">
                                        </div>

                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="singproprodusec col-12 mt-5 mb-4 flex-column">
            <div class="col-12 d-flex justify-content-start align-items-center">
                <h3 class="text-secondary mx-4">Just For Your</h3>
            </div>
            <div class="col-12 d-flex justify-content-center align-items-center">
                <div class="col-10 d-flex justify-content-center align-items-center">
                    <div class="col-12 d-flex justify-content-center align-items-center">
                        <div class="row gap-2 col-12 d-flex justify-content-center align-items-center" id="HomeSingleProdData">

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
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script type="text/javascript" src="https://www.payhere.lk/lib/payhere.js"></script>
    </body>

    </html>
<?php
} else {
    header("Location:Signin.php");
}
