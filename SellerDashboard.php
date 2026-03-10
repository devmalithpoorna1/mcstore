<?php include "connection.php";

session_start();

if (isset($_SESSION["seller"])) {
    $sellerid = $_SESSION["seller"]["seller_id"];
    $selleremi = $_SESSION["seller"]["email"];

    $sellerrs = Database::search("SELECT * FROM `seller` WHERE `seller_id`='$sellerid' AND `email`='$selleremi'");
    if ($sellerrs->num_rows < 1) {
        header("Location:SellerSignin.php");
    }
    $sellerdata = $sellerrs->fetch_assoc();

?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo ($sellerdata["shop_name"]) ?> Dashboard | MC STORE</title>

        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="css/responsive.css">



        <link rel="stylesheet" href="css/framework/bootstrap.min.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    </head>

    <body onload="SellerProduct(1); OrderProdu(1);">
        <section class="sellerdashsection"></section>
        <section class="seller-page-sec">
            <div class="sellerdashsecnd-sec">
                <div class="col-12 p-2">
                    <div class="col-12 d-flex flex-column selledashcard">
                        <div class="col-12 d-flex">
                            <div class="col-2 d-flex bg">
                                <?php
                                $SellerProfile = "assets/profile/seller.png";
                                if (isset($sellerdata["shop_img"]) && !empty($sellerdata["shop_img"])) {
                                    $SellerProfile = $sellerdata["shop_img"];
                                }
                                ?>
                                <a data-bs-toggle="modal" data-bs-target="#sellerprofile" class="col-12 d-flex justify-content-center nav-link gap-1 flex-column">
                                    <img class="col-7 col-lg-2 col-md-2 rounded-5 selproimg" src="<?php echo ($SellerProfile) ?>" alt="">
                                    <h4 id="SelDashSellerName">Hi <span class="selproname"><?php echo ($sellerdata["first_name"]) ?></span></h4>
                                </a>

                            </div>
                            <div class="col-10 d-flex justify-content-center align-items-center">
                                <div class="col-2 d-none d-lg-block"></div>
                                <div class="col-12 text-center">
                                    <h1 class="Selledashh1">Seller DashBoard</h1>
                                </div>
                                <div class="col-2 d-none d-lg-block"></div>
                                <div class="col-2 d-none d-lg-block"></div>

                            </div>
                        </div>
                        <div class="col-12 mb-2">
                            <div class="col-12 d-flex justify-content-end align-items-center">

                            </div>
                        </div>
                        <div class="col-12 mb-2 d-flex flex-column flex-lg-row justify-content-center justify-content-lg-between align-items-center gap-1">
                            <div class="col-12 col-lg-3 d-flex justify-content-center align-content-center selmenu p-1  rounded-3 border border-1 border-dark">
                                <div class="col-12 d-flex justify-content-between align-content-center gap-1">
                                    <?php
                                    $selreprs = Database::search("SELECT * FROM `report` WHERE `seller_id`= '" . $sellerdata["seller_id"] . "'");
                                    $selrepnum = $selreprs->num_rows;
                                    ?>

                                    <div class="col-3 d-flex align-items-center">
                                        <h6 class="text-danger fw-bold">Reports (<?php echo ($selrepnum) ?>)</h6>
                                    </div>
                                    <div class="col-2 d-flex align-items-center">
                                        <a href="SellerMessage.php">
                                            <i class="fa-solid fa-envelope fw-bold fs-2 text-primary" style="cursor: pointer;"></i> 
                                        </a>

                                    </div>
                                    <div class="col-5 d-flex justify-content-end align-items-center">
                                        <button class="btn btn-outline-dark col-12" data-bs-toggle="modal" onclick="OrderProducts(<?php echo ($sellerdata['seller_id']) ?>);">Order Infromation</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-lg-3 d-flex justify-content-end align-items-center bg-black">
                                <button class="btn btn-info col-12 border-2 border-dark" data-bs-toggle="modal" onclick="sellerproductstat(<?php echo ($sellerdata['seller_id']) ?>);">Your Products</button>
                            </div>
                        </div>


                        <div class="col-12 d-flex flex-column flex-lg-row justify-content-center align-items-center sellercard p-2">
                            <div class="col-10 col-lg-8 d-flex flex-column">
                                <div class="col-12 d-flex justify-content-center align-items-center">
                                    <h3>Product Add</h3>
                                </div>
                                <div class="col-12 flex-column">
                                    <div class="col-10 d-none" id="sellregproducerror">
                                        <div class="alert alert-danger text-center" id="sellregproducerror2"></div>
                                    </div>
                                    <div class="col-12 col-lg-3 mb-2">
                                        <input class="form-control fw-bold text-primary border-3 border-dark bg-info text-center" id="SelDashShopName" type="name" disabled value=" <?php echo ($sellerdata["shop_name"]) ?>">

                                    </div>

                                    <div class="col-12 d-flex flex-column flex-lg-row gap-2 mb-2">
                                        <div class="col-12 col-lg-4 mb-2">
                                            <label class="form-label fw-bold" for="">Product Name <span class="text-danger fs-6"><i class="bi bi-asterisk"></i></span></label>
                                            <input type="text" class="form-control border-secondary" placeholder="Plase Enter Product Name" id="SellName">
                                        </div>
                                        <div class="col-12 col-lg-6 mb-2">
                                            <label class="form-label fw-bold" for="">Product Description <span class="text-danger fs-6"><i class="bi bi-asterisk"></i></span></label>
                                            <textarea name="" id="SellDesc" class="form-control border-secondary" rows="1" placeholder="Please Enter Product Description"></textarea>
                                        </div>
                                    </div>

                                    <div class="col-12 d-flex flex-column flex-lg-row mb-2 gap-2">
                                        <div class="col-12 col-lg-2 mb-1">
                                            <label class="form-label fw-bold" for="">Category <span class="text-danger fs-6"><i class="bi bi-asterisk"></i></span></label>
                                            <select class="form-select border-secondary" name="" id="SellCate">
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
                                        <div class="col-12 col-lg-2 mb-1">
                                            <label class="form-label fw-bold" for="">Brand <span class="text-danger fs-6"><i class="bi bi-asterisk"></i></span></label>
                                            <select class="form-select border-secondary" name="" id="SellBrand">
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
                                        <div class="col-12 col-lg-2 mb-1">
                                            <label class="form-label fw-bold" for="">Color<span class="text-danger fs-6"><i class="bi bi-asterisk"></i></span></label>
                                            <select class="form-select border-secondary" name="" id="SellColo">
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
                                        <div class="col-12 col-lg-2 mb-1">
                                            <label class="form-label fw-bold" for="">Size <span class="text-danger fs-6"><i class="bi bi-asterisk"></i></span></label>
                                            <select class="form-select border-secondary" name="" id="SellSize">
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
                                        <div class="col-12 col-lg-2 mb-1">
                                            <label class="form-label fw-bold" for="">Version <span class="text-danger fs-6"><i class="bi bi-asterisk"></i></span></label>
                                            <select class="form-select border-secondary" name="" id="SellVers">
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
                                    <div class="col-12 d-flex flex-column flex-lg-row mb-2 gap-2">
                                        <div class="col-12 col-lg-4">
                                            <label class="form-label fw-bold" for="">Product Image <span class="text-danger fs-6"><i class="bi bi-asterisk"></i></span></label>
                                            <input type="file" class="form-control border-secondary" id="SellProduImg">
                                        </div>
                                        <div class="col-12 col-lg-8 d-flex flex-column flex-lg-row mb-2 gap-2">
                                            <div class="col-12 col-lg-3 mb-2">
                                                <label class="form-label fw-bold" for="">Meterial <span class="text-danger fs-6"><i class="bi bi-asterisk"></i></span></label>
                                                <input type="text" class="form-control border-secondary" id="SellMete" placeholder="Enter Meterial">
                                            </div>
                                            <div class="col-12 col-lg-3 mb-2">
                                                <label class="form-label fw-bold" for="">Version</label>
                                                <input type="text" class="form-control border-secondary" id="SellSubVer" placeholder="Enter Version">
                                            </div>
                                            <div class="col-12 col-lg-3 mb-2">
                                                <label class="form-label fw-bold" for="">Capability</label>
                                                <input type="text" class="form-control border-secondary" id="SellCapabili" placeholder="Enter Capability">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 mb-2">
                                        <div class="col-12 col-lg-10">
                                            <label for="" class="form-label fw-bold">Sub Description</label>
                                            <textarea name="" id="SellSubDesc" class="form-control border-secondary" rows="1" placeholder="Enter Sub Description"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-12 d-flex flex-column flex-lg-row mb-2 gap-2">
                                        <div class="col-12 col-lg-5 mb-1">
                                            <label class="form-label fw-bold" for="">Image 1<span class="text-danger fs-6"><i class="bi bi-asterisk"></i></span></label>
                                            <input type="file" class="form-control border-secondary" id="SellImg1">
                                        </div>
                                        <div class="col-12 col-lg-5 mb-1">
                                            <label class="form-label fw-bold" for="">Image 2<span class="text-danger fs-6"><i class="bi bi-asterisk"></i></span></label>
                                            <input type="file" class="form-control border-secondary" id="SellImg2">
                                        </div>
                                    </div>
                                    <div class="col-12 d-flex flex-column flex-lg-row mb-2 gap-2">
                                        <div class="col-12 col-lg-5 mb-1">
                                            <label class="form-label fw-bold" for="">Image 3<span class="text-danger fs-6"><i class="bi bi-asterisk"></i></span></label>
                                            <input type="file" class="form-control border-secondary" id="SellImg3">
                                        </div>
                                        <div class="col-12 col-lg-5 mb-1">
                                            <label class="form-label fw-bold" for="">Image 4<span class="text-danger fs-6"><i class="bi bi-asterisk"></i></span></label>
                                            <input type="file" class="form-control border-secondary" id="SellImg4">
                                        </div>
                                    </div>

                                    <div class="col-12 col-lg-10 mb-2 d-flex justify-content-center align-content-center">
                                        <button class="btn btn-warning w-50 border-4 border-secondary" onclick="SellerProductRegis(<?php echo ($sellerdata['seller_id']) ?>);">Add Product</button>
                                    </div>

                                </div>
                            </div>
                            <div class="col-12 col-lg-3 d-flex flex-column align-content-center justify-content-center">
                                <div class="col-0 d-flex justify-content-center align-items-center">
                                    <h3>Stock Add</h3>
                                </div>
                                <div class="col-12 d-none" id="sellregpstockerror">
                                    <div class="alert alert-danger text-center" id="sellregpstockerror2"></div>
                                </div>
                                <div class="col-12 mb-2">
                                    <label for="" class="form-label fw-bold">Product Name<span class="text-danger fs-6"><i class="bi bi-asterisk"></i></span></label>
                                    <select name="" id="SellStProName" class="form-select border-3 border-secondary">
                                        <option value="0">Select Product</option>
                                        <?php
                                        $rs = Database::search("SELECT * FROM `product_details` WHERE `seller_id`='" . $sellerdata["seller_id"] . "'");
                                        $num = $rs->num_rows;
                                        for ($x = 0; $x < $num; $x++) {
                                            $d = $rs->fetch_assoc();
                                        ?>
                                            <option value="<?php echo ($d["id"]); ?>"><?php echo ($d["name"]); ?></option>
                                        <?php
                                        }

                                        ?>
                                    </select>
                                </div>
                                <div class="col-12 mb-2">
                                    <label for="" class="form-label fw-bold">Quantity<span class="text-danger fs-6"><i class="bi bi-asterisk"></i></span></label>
                                    <input type="text" class="form-control border-3 border-secondary" placeholder="Enter Product Quantity" id="SellStQty">
                                </div>
                                <div class="col-12 mb-2">
                                    <label for="" class="form-label fw-bold">Price<span class="text-danger fs-6"><i class="bi bi-asterisk"></i></span></label>
                                    <input type="text" class="form-control border-3 border-secondary" placeholder="Enter Product Price" id="SellStPrice">
                                </div>
                                <div class="col-12 mb-2">
                                    <button class="btn btn-primary w-100" onclick="SellerStock(<?php echo ($sellerdata['seller_id']) ?>);">Add Stock</button>
                                </div>
                            </div>
                        </div>


                        <div class="col-12 d-flex justify-content-end mt-4">
                            <div class="col-9 d-flex justify-content-end ">
                                <a href="SellerSignOut.php" class=" col-12 d-flex justify-content-end"><button class="btn btn-danger col-5 col-lg-2">Sign Out</button></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!--Order Details Modal -->
            <div class="modal fade" id="OrderModel" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" araria-hidden="true">
                <div class="modal-dialog dialog-centered modal-dialog modal-xl modal-fullscreen-md-down">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-2" id="staticBackdropLabel">Order Details</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="col-12 d-flex justify-content-center align-items-center flex-column">
                                <div class="col-12 table-responsive" id="orderDetails">

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!--Seller Profile -->
            <div class="modal fade" id="sellerprofile" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog modal-fullscreen-md-down modal-xl">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-1 fw-bold text-center" id="staticBackdropLabel">Profile</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="col-12 d-flex flex-column justify-content-center align-content-center p-3">


                                <div class="col-12 d-flex justify-content-center mb-2 gap-3 flex-column align-items-center">
                                    <div class="mb-2">

                                        <img src="<?php echo ($SellerProfile) ?>" alt="" class="sellerprofile mt-3" id="SellerImageTag">

                                    </div>
                                    <div class="col-12 col-lg-4  mb-1">
                                        <input type="file" class="form-control border-primary" id="shop_img" onchange="UpdateSelProImg();">
                                    </div>
                                    <div class="col-12 col-lg-4  mb-2">
                                        <button class="btn btn-primary col-12" onclick="SelProImgUploade(<?php echo ($sellerdata['seller_id']) ?>);">Uploade</button>
                                    </div>
                                </div>
                                <div class="col-5 d-none">
                                    <input id="SellProId" class="form-control" type="text" disabled value="<?php echo ($sellerdata["seller_id"]) ?>">
                                </div>
                                <div class="col-12 mb-2 d-flex flex-column flex-lg-row justify-content-center align-items-center gap-3">

                                    <div class="col-12 col-lg-3 mb-2">
                                        <label for="" class="form-label">Fist Name</label>
                                        <input value="<?php echo ($sellerdata["first_name"]) ?>" type="name" class="form-control border-primary fw-bold" id="SellFirstName" placeholder="Enter First Name">
                                    </div>
                                    <div class="col-12 col-lg-3 mb-2">
                                        <label for="" class="form-label">Last Name Name</label>
                                        <input value="<?php echo ($sellerdata["last_name"]) ?>" type="name" class="form-control border-primary fw-bold" id="SellLastName" placeholder="Enter Last Name">
                                    </div>
                                    <div class="col-12 col-lg-5 mb-2">
                                        <label for="" class="form-label">Emaill Address</label>
                                        <input value="<?php echo ($sellerdata["email"]) ?>" type="email" class="form-control border-primary fw-bold" id="SellEmail" placeholder="Enter Email Address">
                                    </div>
                                </div>
                                <div class="col-12 mb-2 d-flex flex-column flex-lg-row justify-content-center align-items-center gap-3">
                                    <div class="col-12 col-lg-3 mb-2">
                                        <label for="" class="form-label">Shop Name</label>
                                        <input value="<?php echo ($sellerdata["shop_name"]) ?>" type="name" class="form-control border-primary fw-bold" id="SellShopNam" placeholder="Enter Shop Name">
                                    </div>
                                    <div class="col-12 col-lg-3 mb-2">
                                        <label for="" class="form-label">Mobile Number</label>
                                        <input value="<?php echo ($sellerdata["mobile"]) ?>" type="number" class="form-control border-primary fw-bold" id="SellNumbe" placeholder="Enter Mobile Number">
                                    </div>
                                    <div class="col-12 col-lg-3 mb-2">
                                        <label for="" class="form-label">Postal Code</label>
                                        <input value="<?php echo ($sellerdata["postal_code"]) ?>" type="number" class="form-control border-primary fw-bold" id="SellPostal" placeholder="Enter Pstal Code">
                                    </div>
                                </div>
                                <div class="col-12 mb-2 d-flex flex-column flex-lg-row justify-content-center align-items-center gap-3">
                                    <div class="col-12 col-lg-6 mb-2">
                                        <label for="" class="form-label">Address</label>
                                        <input value="<?php echo ($sellerdata["address"]) ?>" type="name" class="form-control border-primary fw-bold" id="SellAddress" placeholder="Enter Shop Address">
                                    </div>

                                </div>


                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary w-25 fw-bold" onclick="SellerProfileUpdate(<?php echo ($sellerdata['seller_id']) ?>)">Update</button>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Seller Product -->
            <div class="modal fade" id="sellerProductmode" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog modal-fullscreen-md-down modal-xl">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-1 fw-bold text-center" id="staticBackdropLabel">Your Product</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="col-12 d-flex flex-column justify-content-center align-content-center p-3">

                                <div class="col-12">
                                    <div class="col-3 d-none">
                                        <label for="" class="form-label">Your Id</label>
                                        <input id="SelProdectId" class="form-control" type="text" value="<?php echo ($sellerdata["seller_id"]) ?>" disabled>
                                    </div>
                                </div>

                                <div class="col-12 d-flex justify-content-center align-items-center">
                                    <div class="col-11 table-responsive" id="selleprodata"></div>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>
            </div>


            <!-- Seller Product Update -->

            <div class="modal fade col-12" id="sellerupdateproducts" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-xl modal-fullscreen-md-down">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="staticBackdropLabel">Update Product</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="col-12 d-flex flex-column  gap-3">

                                <div class="col-12 d-none" id="upproducerror">
                                    <div class="alert alert-danger text-center" id="upproducerror2"></div>
                                </div>
                                <div class="col-12">
                                    <!-- shop -->

                                    <div class="col-12 d-none">
                                        <label for="" class="form-label">Product Id</label>
                                        <input class="form-control" type="text" id="SellerProductUpId" disabled>

                                    </div>

                                    <div class="col-12 col-lg-2 d-flex flex-column ">
                                        <label class="form-label" for="">Shop Name</label>
                                        <select class="form-control border-primary" id="UpdateSellerProdShop" value="<?php echo ($_SESSION["seller"]["shop_name"]) ?>" disabled>
                                            <?php
                                            $rs = Database::search("SELECT * FROM `seller`");
                                            $num = $rs->num_rows;
                                            for ($x = 0; $x < $num; $x++) {
                                                $d = $rs->fetch_assoc();
                                            ?>
                                                <option value="<?php echo ($d["seller_id"]); ?>"><?php echo ($d["shop_name"]); ?></option>

                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label for="" class="form-label">Product Name </label>
                                    <input type="text" class="form-control border-primary" id="SelleUpdateProdName">
                                </div>
                                <div class="col-12">
                                    <label for="" class="form-label">Product Description </label>
                                    <textarea type="text" class="form-control border-primary" id="SelleUpdateProdDesc" row="1"></textarea>
                                </div>
                            </div>

                            <hr>
                            <div class="col-12 d-flex flex-column flex-lg-row gap-4 justify-content-center align-items-center">


                                <!-- Category -->

                                <div class="col-12 col-lg-2 d-flex flex-column mb-3">
                                    <label class="form-label" for="">Category</label>
                                    <select class="form-select border-primary" id="SelleUpdateProdCat">
                                        <option value="0">Select Categorys</option>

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


                                <!-- Brand -->
                                <div class="col-12 col-lg-2 d-flex flex-column mb-3">
                                    <label class="form-label" for="">Brand</label>
                                    <select class="form-select border-primary" id="SelleUpdateProdBrandd">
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


                                <!-- Color -->
                                <div class="col-12 col-lg-2 d-flex flex-column mb-3">
                                    <label class="form-label" for="">Color</label>
                                    <select class="form-select border-primary" id="SelleUpdateProdColored">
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


                                <!-- Size -->
                                <div class="col-12 col-lg-2 d-flex flex-column mb-3">
                                    <label class="form-label" for="">Size </label>
                                    <select class="form-select border-primary" id="SelleUpdateProdSizeed">
                                        <option value="0">Select Size </option>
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


                                <!-- Version -->
                                <div class="col-12 col-lg-2 d-flex flex-column mb-3">
                                    <label class="form-label" for="">Vesrsion</label>
                                    <select class="form-select border-primary" id="SelleUpdateProdVersiion">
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
                            <hr>
                            <div class="col-12 d-flex justify-content-center align-items-center">
                                <img src="" class="col-7 col-lg-2 prodimg" id="SelleProdUpdateImgTag">
                            </div>

                            <div class="col-12 mb-3 d-flex flex-column">
                                <label class="form-label" for="">Product Image</label>
                                <input class="form-control border-primary" type="file" id="SelleUpdateProdImage" onchange="SelleUpdateProductimg();">
                            </div>

                            <hr>

                            <div class="col-12 d-flex flex-column flex-lg-row mb-3 gap-3 justify-content-center">
                                <div class="col-12 col-lg-3">
                                    <label for="" class="form-label">Meterial</label>
                                    <input type="text" class="form-control border-primary" placeholder="Please Enter Your Product Meterial" id="SelleUpProMeterial">
                                </div>
                                <div class="col-12 col-lg-3">
                                    <label for="" class="form-label">Version</label>
                                    <input type="text" class="form-control border-primary" placeholder="Please Enter Your Product Version" id="SelleUpProVersion">
                                </div>
                                <div class="col-12 col-lg-3">
                                    <label for="" class="form-label">Capability</label>
                                    <input type="text" class="form-control border-primary" placeholder="Please Enter Your Product Capability" id="SelleUpProCapability">
                                </div>
                            </div>

                            <div class="col-12 mb-3">
                                <label for="" class="form-label">Sub Description</label>
                                <textarea class="form-control border-primary" rows="1" name="" id="SelleUpSubDesc" placeholder="Please Enter Your Product Sub Description"></textarea>
                            </div>
                            <di class="col-12 mb-4">
                                <h3>Description Image</h3>
                            </di>
                            <div class="col-12 d-flex flex-column flex-lg-row justify-content-center align-items-center mt-5 mb-3 gap-1">
                                <div class="col-6 col-lg-3 subimgbody d-flex justify-content-center align-items-center flex-column mb-3 gap-2">
                                    <label for="" class="form-label">Image 1</label>
                                    <img src="" alt="" class=" subupimg" id="SelleUpSubImage1">
                                    <input type="file" class="form-control border-primary col-12 col-lg-2" id="SelleUpsubTagimg1" onchange="SelleUpdateProductDesSubImg1();">
                                </div>
                                <div class="col-6 col-lg-3 subimgbody d-flex justify-content-center align-items-center flex-column mb-3 gap-2">
                                    <label for="" class="form-label">Image 2</label>
                                    <img src="" alt="" class="subupimg" id="SelleUpSubImage2">
                                    <input type="file" class="form-control border-primary col-12 col-lg-2" id="SelleUpsubTagimg2" onchange="SelleUpdateProductDesSubImg2();">
                                </div>
                                <div class="col-6 col-lg-3 subimgbody d-flex justify-content-center align-items-center flex-column mb-3 gap-2">
                                    <label for="" class="form-label">Image 3</label>
                                    <img src="" alt="" class=" subupimg" id="SelleUpSubImage3">
                                    <input type="file" class="form-control border-primary col-12 col-lg-2" id="SelleUpsubTagimg3" onchange="SelleUpdateProductDesSubImg3();">
                                </div>
                                <div class="col-6 col-lg-3 subimgbody d-flex justify-content-center align-items-center flex-column mb-3 gap-2">
                                    <label for="" class="form-label">Image 4</label>
                                    <img src="" alt="" class="subupimg" id="SelleUpSubImage4">
                                    <input type="file" class="form-control border-primary col-12 col-lg-2" id="SelleUpsubTagimg4" onchange="SelleUpdateProductDesSubImg4();">
                                </div>

                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-success" onclick="SelleUpdateProducts(<?php echo ($sellerdata['seller_id']) ?>);">Update</button>
                        </div>


                    </div>
                </div>
            </div>
        </section>

        <style>
            .subupimg {
                border: 7px double black;
                border-radius: 10px;
                width: 50%;
                height: 110px;
            }
        </style>
        <script src="js/script.js"></script>
        <script src="js/framwork/bootstrap.bundle.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </body>

    </html>
<?php
} else {
    header("Location:SellerSignin.php");
}
?>