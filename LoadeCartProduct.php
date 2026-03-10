<div class="col-12 d-flex flex-column flex-lg-row  gap-2 justify-content-lg-start align-items-center align-items-lg-start ">
    <!-- Cart -->
    <div class="col-11 col-lg-8 bg-light p-2 border border-2 border-primary-subtle rounded-2 d-flex justify-content-center align-items-center mb-2 mb-lg-0 ">
        <div class="col-12 d-flex justify-content-center align-items-center row gap-4 cartlistbody">

            <?php
            include "connection.php";
            session_start();
            if (isset($_SESSION["user"])) {


                $userId = $_SESSION["user"]["id"];
                $useremi = $_SESSION["user"]["email"];
                $rs = Database::search("SELECT * FROM `Cart_Details` WHERE `user_id`='$userId' AND `email`='$useremi'");
                $num = $rs->num_rows;
            }
            ?>
            <?php

            $netTotal = 0;
            for ($x = 0; $x < $num; $x++) {
                $data = $rs->fetch_assoc();
                $stockId = $data["stock_id"];

                $rs3 = Database::search("SELECT * FROM  `stock_product_details` WHERE `stock_id`='$stockId' ");
                $row = $rs3->fetch_assoc();

            ?>

                <div class="col-5 col-lg-12 p-1 d-flex justify-content-center align-items-center border border-1 border-dark-subtle rounded-3 flex-column">
                    <div class="col-12 d-flex justify-content-center align-items-center">
                        <div class=" p-1 d-flex justify-content-center align-items-center">
                            <div class="col-12 d-flex flex-column flex-lg-row gap-1">
                                <div class="col-12 col-lg-1 d-flex align-items-start align-items-lg-center">

                                    <!-- Check Box -->
                                    <?php
                                    if ($data["cart_status"] == '1') {
                                    ?>
                                        <i class="fa-solid fa-square-check fs-4 cartstat" onclick="ChangeCartStatus(<?php echo ($data['cart_id']); ?> ,0);"></i>
                                    <?php
                                    } else {
                                    ?>
                                        <i class="fa-regular fa-square-check fs-4 cartstat" onclick="ChangeCartStatus(<?php echo ($data['cart_id']); ?> ,1);"></i>
                                    <?php

                                    }

                                    ?>
                                </div>

                                <a href="ProductSingelView.php?products=<?php echo ($row["stock_id"]); ?>" class="col-12 col-lg-2 d-flex justify-content-center align-items-center">
                                    <img src="<?php echo ($row["prodimg"]) ?>" alt="" class="col-12">
                                </a>

                                <div class="col-12 col-lg-7 d-flex flex-column justify-content-center align-items-center">

                                    <div class="col-12  d-flex justify-content-center align-items-center">
                                        <div class="col-12 d-flex flex-column justify-content-center align-items-center">
                                            <div class="col-12 d-flex justify-content-center align-items-center">
                                                <h5 class="fs-6 text-primary"><?php echo ($row["name"]) ?></h5>
                                            </div>
                                            <div class="col-12 d-flex justify-content-center align-items-center d-none d-lg-block d-md-none">
                                                <h6 class="fs-6 text-center"><?php echo ($row["brand_name"]) ?> | <?php echo ($row["cat_name"]) ?></h6>
                                            </div>
                                            <div class="col-12 d-flex justify-content-center align-items-center">
                                                <h5 class="fs-6 text-danger">
                                                    <spanc class="fw-bold fs-5">Rs.</spanc><?php echo ($data["price"]) ?>
                                                </h5>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-lg-7  d-flex  justify-content-center align-items-center">
                                        <div class=" d-flex justify-content-center align-items-center">
                                            <button class="btn btn-outline-secondary" onclick="perMinqty(<?php echo ($data['cart_id']) ?> )"><i class="fa-solid fa-minus"></i></button>
                                        </div>
                                        <div class="d-flex justify-content-center align-items-center">
                                            <input type="number" class="form-control border border-dark-subtle fw-bold blackberry text-center my-0" disabled value="<?php echo ($data["cartqty"]) ?>" id="qty-<?php echo $data['cart_id']; ?>">
                                        </div>
                                        <div class="d-flex justify-content-center align-items-center">
                                            <button class="btn btn-outline-secondary" onclick="perPlusqty(<?php echo ($data['cart_id']) ?>);"><i class="fa-solid fa-plus"></i></button>
                                        </div>

                                    </div>


                                    <div class="col-12 d-flex justify-content-center align-items-center">
                                        <h5 class="fs-6 text-danger">
                                            <?php
                                            $pTotal = $row["price"] * $data["cartqty"];
                                            if ($data["cart_status"] == '1') {
                                                $netTotal += $pTotal;
                                            }

                                            ?>
                                            <spanc class="fw-bold fs-5">Rs.</spanc><?php echo ($pTotal) ?>
                                        </h5>
                                    </div>

                                </div>


                                <div class="col-12 col-lg-1 d-flex justify-content-center align-items-center gap-2">
                                    <div class="d-flex justify-content-center align-items-center"><i class="fa-solid fa-heart whishlistcart"></i></div>
                                    <div class="d-flex justify-content-center align-items-center"><i class="fa-solid fa-trash delatecart" onclick="PerRemoveFromCart(<?php echo ($data['stock_id']) ?> ,<?php echo ($data['user_id']) ?> );"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 p-2 d-flex justify-content-end align-items-center">
                        <div class="col-12 col-lg-3 d-flex justify-content-center align-items-center">
                            <div class="col-12 d-flex flex-column flex-lg-row justify-content-center align-items-center">
                                <div class="col-2 d-flex justify-content-center align-items-center d-none d-lg-block">
                                    <img src="<?php echo ($row["shop_img"]) ?>" alt="" class="col-10" style="border-radius: 100px;">
                                </div>
                                <a class="col-12 col-lg-5 d-flex justify-content-center align-items-center" href="SingleSellerProduct.php?SelleProduct=<?php echo ($row["seller_id"]); ?>">
                                    <h6 class="fs-6 fw-bold  text-decoration-underline cartprosename"><?php echo ($row["shop_name"]) ?></h6>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php
            }
            ?>
        </div>
    </div>
    <!-- Summery -->
    <div class="col-12 col-lg-4 bg-light p-2 border border-2 border-primary-subtle rounded-2 summerybody p-1">

        <div class="col-12 d-flex justify-content-between justify-content-lg-center align-items-center flex-lg-column">
            <div class="col-12 d-lg-flex justify-content-center align-items-center d-none d-lg-block">
                <h3 class="fs-5 fw-bold text-secondary-emphasis">Oder Summery</h3>
            </div>

            <div class="col-12 d-lg-flex justify-content-center justify-content-lg-start align-items-center d-none d-lg-inline">
                <i class="fa-solid fa-location-dot text-danger"></i>
                <?php
                $uaddresrs = Database::search("SELECT * FROM `user_address` WHERE `user_id`='$userId'");
                $adnum = $uaddresrs->num_rows;
                $adrow = $uaddresrs->fetch_assoc();
                if ($adnum > 0) {
                ?>
                    <option class="text-secondary-emphasis" value="<?php echo ($adrow["user_id"]) ?>" id="Uadd"><?php echo ($adrow["address"]) ?></option>
                <?php
                } else {
                ?>

                <?php
                }

                ?>

            </div>

            <div class="bg-light col-12 d-none d-lg-block">
                <hr>
            </div>

            <?php


            if ($adnum > 0) {
            ?>
                <?php

                $usdelers = Database::search("SELECT * FROM `delevery` WHERE `provinces_id`='" . $adrow["provinces_id"] . "'");
                $usdelnum = $usdelers->num_rows;
                $usdedata = $usdelers->fetch_assoc();
                $userdelelveryfee = $usdedata["del_fee"];

                $Cartdelevery = $userdelelveryfee;
                $netTotal += $Cartdelevery;
                $result2 = Database::search("SELECT * FROM `Cart_Details` WHERE `user_id`='$userId' AND `email`='$useremi' AND `cart_status`='1'");
                $chnum = $result2->num_rows
                ?>
                <div class="col-3 col-lg-12 d-flex">
                    <span class="fs-6 text-primary">Items </span><span class="fs-6"> (<?php echo $chnum; ?>)</span>
                </div>

                <div class="col-3 col-lg-12 d-flex justify-content-start align-items-center d-none d-lg-block">
                    <div class="col-12 d-flex justify-content-between align-items-center">


                        <div class="col-5 d-flex justify-content-start align-items-center">
                            <h6 class="text-success">Shipping Fee</h6>
                        </div>
                        <div class="col-5 d-flex justify-content-end align-items-center">
                            <h6 class="text-success">Rs.<?php echo $Cartdelevery; ?>.00</h6>
                        </div>
                    </div>
                </div>
                <div class="col-3 col-lg-12 d-flex justify-content-start align-items-center">
                    <div class="col-12 d-flex justify-content-between align-items-center flex-column flex-lg-row">
                        <div class="col-12 col-lg-5 d-flex justify-content-center justify-content-lg-start align-items-center">
                            <h6 class="fw-bold text-danger">Net Total</h6>
                        </div>
                        <div class="col-12 col-lg-5 d-flex justify-content-center justify-content-lg-end align-items-center">
                            <h6 class=" text-danger fs-6">Rs.<?php echo $netTotal; ?>.00</h6>
                        </div>
                    </div>
                </div>
            <?php
            } else {
            ?>


            <?php
            }

            ?>
            <div class="col-lg-12 p-1 d-flex col-4 justify-content-center align-items-center ">
                <?php
                $prochers = Database::search("SELECT * FROM `cart` WHERE `user_id`='$userId' AND `cart_status`='1'");
                $procehnum2 = $prochers->num_rows;
                if ($procehnum2 < 1) {
                ?>

                    <button class="btn btn-info col-12" disabled>Check Out</button>
                <?php
                } else {
                ?>
                    <button class="btn btn-info col-12" onclick="PerCheckOut();">Check Out</button>
                <?php
                }
                ?>

            </div>
        </div>
    </div>


</div>

<style>
    .cartstat {
        cursor: pointer;
    }
</style>