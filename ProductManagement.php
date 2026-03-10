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
        <title>Product Management | MC STOR</title>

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

    <body onload="loadeProduct(1)">

        <?Php include "AdminHeader.php"  ?>


        <section class="selle-sec">

            <div class="container-fluid">
                <div class="adselti-body col-12 d-flex flex-column justify-content-center align-items-center mb-3">
                    <h1 class="ad1title">MC STORE</h1>
                    <h2 class="ad2title">Product Management</h2>
                </div>

                <dic class="col-12 d-flex justify-content-center align-items-center mb-3">

                    <div class="col-12 d-flex flex-column flex-lg-row gap-4 justify-content-center">
                        <div class="col-12 col-lg-2">
                            <button class="btn btn-dark w-100 border-warning" data-bs-toggle="modal" data-bs-target="#addcategoris">Add Category</button>
                        </div>
                        <div class="col-12 col-lg-2">
                            <button class="btn btn-dark w-100 border-warning" data-bs-toggle="modal" data-bs-target="#addbrand">Add Brand</button>
                        </div>
                        <div class="col-12 col-lg-2">
                            <button class="btn btn-dark w-100 border-warning" data-bs-toggle="modal" data-bs-target="#addcolor">Add color</button>
                        </div>
                        <div class="col-12 col-lg-2">
                            <button class="btn btn-dark w-100 border-warning" data-bs-toggle="modal" data-bs-target="#addsize">Add Size</button>
                        </div>
                        <div class="col-12 col-lg-2">
                            <button class="btn btn-dark w-100 border-warning" data-bs-toggle="modal" data-bs-target="#addversion">Add Version</button>
                        </div>

                    </div>

                </dic>

                <div class="col-12 d-flex justify-content-center align-items-center mb-2">
                    <div class="col-12 col-lg-8">
                        <button class="btn btn-secondary w-100" data-bs-toggle="modal" data-bs-target="#registerproducts">Register Product</button>
                    </div>
                </div>


                <div class="col-12 d-flex justify-content-center align-items-center mb-3">
                    <div class="col-10 col-lg-8">
                        <input class="form-control" type="text" placeholder="Enter User Email Address">
                    </div>
                    <div class="col-1 card">
                        <span class="btn btn-primary"><i class="fa-solid fa-magnifying-glass" style="color: #ffffff;"></i></span>
                    </div>
                </div>
                <!-- Table -->
                <div class="col-12 selsdeta h-auto p-4">
                    <div class="col-12 d-flex flex-column" id="produdeta">

                    </div>
                </div>

            </div>

            <!-- Add Categori Modal -->
            <div class="modal fade" id="addcategoris" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Categoris</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="col-12 d-none" id="producerror">
                                <div class="alert alert-danger text-center" id="producerror2"></div>
                            </div>
                            <div class="col-12">
                                <label for="" class="form-label">Enter Category Name</label>
                                <input type="text" class="form-control border-primary" id="ProductCategory">
                            </div>
                            <div class="col-12">
                                <label for="" class="form-label">Select Category Image</label>
                                <input type="file" class="form-control border-primary" id="ProdCatImage">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-success" onclick="RegisterCategory();">Add</button>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Add Brand Modal -->
            <div class="modal fade" id="addbrand" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Brand</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="col-12 d-none" id="producerror">
                                <div class="alert alert-danger text-center" id="producerror2"></div>
                            </div>
                            <div class="col-12">
                                <label for="" class="form-label">Enter Brand Name</label>
                                <input type="text" class="form-control border-primary" id="ProductBrand">
                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-success" onclick="RegisterBrand();">Add</button>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Add Color Modal -->
            <div class="modal fade" id="addcolor" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Color</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="col-12 d-none" id="producerror">
                                <div class="alert alert-danger text-center" id="producerror2"></div>
                            </div>
                            <div class="col-12">
                                <label for="" class="form-label">Enter Color Name</label>
                                <input type="text" class="form-control border-primary" id="ProductColor">
                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-success" onclick="RegisterColor();">Add</button>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Add Size Modal -->
            <div class="modal fade" id="addsize" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Size </h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="col-12 d-none" id="producsizeerror">
                                <div class="alert alert-danger text-center" id="producsizeerror2"></div>
                            </div>
                            <div class="col-12">
                                <label for="" class="form-label">Enter Size </label>
                                <input type="text" class="form-control border-primary" id="ProductSize">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-success" onclick="RegisterSize();">Add</button>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Add Version Modal -->
            <div class="modal fade" id="addversion" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Version</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="col-12 d-none" id="producvererror">
                                <div class="alert alert-danger text-center" id="producvererror2"></div>
                            </div>
                            <div class="col-12">
                                <label for="" class="form-label">Enter Version</label>
                                <input type="text" class="form-control border-primary" id="ProductVersion">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-success" onclick="RegisterVersion();">Add</button>
                        </div>
                    </div>
                </div>
            </div>






            <!--  Product Register Modal -->
            <div class="modal fade col-12" id="registerproducts" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-xl modal-fullscreen-md-down">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="staticBackdropLabel">Register Product</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="col-12 d-flex flex-column  mb-3 gap-3">

                                <div class="col-12 d-none" id="regproducerror">
                                    <div class="alert alert-danger text-center" id="regproducerror2"></div>
                                </div>
                                <div class="col-12">

                                    <div class="col-12">
                                        <h3>Required</h3>
                                    </div>
                                    <!-- shop -->
                                    <div class="col-12 col-lg-2 d-flex flex-column mb-1">
                                        <label class="form-label" for="">Shop Name <span><i class="bi bi-asterisk text-danger"></i></span></label>
                                        <select class="form-select border-primary" id="ProductShopp">
                                            <option value="0">Select Shop</option>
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
                                    <label for="" class="form-label">Product Name <span><i class="bi bi-asterisk text-danger"></i></span></label>
                                    <input type="text" class="form-control border-primary" id="productName" placeholder="Enter Your Product Name">
                                </div>
                                <div class="col-12">
                                    <label for="" class="form-label">Product Description <span><i class="bi bi-asterisk text-danger"></i></span></label>
                                    <textarea type="text" class="form-control border-primary" id="ProductDesc" row="1" placeholder="Enter Your Product Description"></textarea>
                                </div>
                            </div>

                            <hr>

                            <div class="col-12 d-flex justify-content-center align-items-center mb-4">
                                <div class="col-10">
                                    <p class="text-center  text-primary"><span class="text-danger fw-bold">Noted:</span> Select the size only if your product has a size. Or mention "NO SIZE". And select the version only if your product has a version. Or mention "NO version".</p>

                                </div>
                            </div>
                            <div class="col-12 d-flex flex-column flex-lg-row gap-4 justify-content-center align-items-center">


                                <!-- Category -->

                                <div class="col-12 col-lg-2 d-flex flex-column mb-3">
                                    <label class="form-label" for="">Category <span><i class="bi bi-asterisk text-danger"></i></span></label>
                                    <select class="form-select border-primary" id="ProductCat">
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
                                    <label class="form-label" for="">Brand<span><i class="bi bi-asterisk text-danger"></i></span></label>
                                    <select class="form-select border-primary" id="ProductBrandd">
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
                                    <label class="form-label" for="">Color<span><i class="bi bi-asterisk text-danger"></i></span></label>
                                    <select class="form-select border-primary" id="ProductColored">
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
                                    <a href="" class="ui fluid fw-bold" data-inverted="" data-tooltip="Mention here only if it is related to the product you are selling" data-position="top left" data-variation="mini"><label class="form-label" for="">Size <span><i class="bi bi-asterisk text-danger"></i></span> <span>(Hover me)</span> </label></a>
                                    <select class="form-select border-primary" id="ProductSizeed">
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


                                <!-- Version -->
                                <div class="col-12 col-lg-2 d-flex flex-column mb-3">
                                    <a href="" class="ui fluid fw-bold" data-inverted="" data-tooltip="Mention here only if it is related to the product you are selling" data-position="top left" data-variation="mini"><label class="form-label" for="">Version <span><i class="bi bi-asterisk text-danger"></i></span> <span>(Hover me)</span> </label></a>
                                    <select class="form-select border-primary" id="ProductVersioon">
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
                                    <label class="form-label text-primary" for=""></label>
                                </div>


                            </div>

                            <div class="col-12 mb-3 d-flex flex-column">
                                <label class="form-label" for="">Product Image <span><i class="bi bi-asterisk text-danger"></i></span></label>
                                <input class="form-control border-primary" type="file" id="ProductImage">
                            </div>

                            <div class="col-12">
                                <div class="col-12">
                                    <h2 class=""> Specifications</h2>
                                </div>


                                <div class="col-12 d-flex justify-content-center align-items-center mb-4">
                                    <div class="col-7">
                                        <p class="text-center text-primary"><span class="text-danger fw-bold">Noted:</span> If the version required for your product is not listed above, please specify the version applicable to your product here. And mention here only if your product has a Capability.</p>

                                    </div>
                                </div>


                                <div class="col-12 d-flex flex-column flex-lg-row justify-content-center align-content-center gap-3 mb-4">
                                    <div class="col-12 col-lg-2">
                                        <label class="form-label" for="">Meterial<span><i class="bi bi-asterisk text-danger"></i></span></label>
                                        <input class="form-control border-primary" type="text" id="RegMete" placeholder="Enter Your Product Meterial">
                                    </div>
                                    <div class="col-12 col-lg-2">
                                        <a class="ui fluid fw-bold"><label class="form-label" for="">Version</label></a>

                                        <input class="form-control border-primary" type="text" id="RegVers" placeholder="Enter Your Product Version">
                                    </div>
                                    <div class="col-12 col-lg-2">
                                        <label class="form-label" for="">Capability </label>
                                        <input class="form-control border-primary" type="text" id="Regcapa" placeholder="Enter Your Product Capability">
                                    </div>
                                </div>

                            </div>
                            <hr>

                            <div class="col-12 mb-3 ">
                                <div class="col-12 mb-2">
                                    <h3>Sub Descriptions</h3>
                                </div>
                                <hr>
                                <div class="col-12 mb-3">
                                    <label for="" class="form-label">You Product Sub Description</label>
                                    <textarea class="form-control border-primary" rows="1" name="" id="RegSubDescrip" placeholder="Enter Your Product Sub Description"></textarea>
                                </div>

                                <div class="row d-flex flex-column flex-lg-row justify-content-center ">
                                    <div class="col-12 col-lg-5 mb-2">
                                        <label for="" class="form-label">Image 1 <span><i class="bi bi-asterisk text-danger"></i></span></label>
                                        <input class="form-control border-primary" type="file" id="RegSubImage1">
                                    </div>
                                    <div class="col-12 col-lg-5 mb-2">
                                        <label for="" class="form-label">Image 2 <span><i class="bi bi-asterisk text-danger"></i></span></label>
                                        <input class="form-control border-primary" type="file" id="RegSubImage2">
                                    </div>
                                    <div class="col-12 col-lg-5 mb-2">
                                        <label for="" class="form-label">Image 3 <span><i class="bi bi-asterisk text-danger"></i></span></label>
                                        <input class="form-control border-primary" type="file" id="RegSubImage3">
                                    </div>
                                    <div class="col-12 col-lg-5 mb-2">
                                        <label for="" class="form-label">Image 4 <span><i class="bi bi-asterisk text-danger"></i></span></label>
                                        <input class="form-control border-primary" type="file" id="RegSubImage4">
                                    </div>

                                </div>



                            </div>

                        </div>


                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-success" onclick="AdmRegisterProducts();">Register</button>
                        </div>
                    </div>
                </div>
            </div>




            <!--  Product Update Modal -->
            <div class="modal fade col-12" id="updateproducts" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-xl modal-fullscreen-md-down">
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

                                    <div class="col-12 ">
                                        <label for="" class="form-label">Product Id</label>
                                        <input class="form-control" type="text" id="ProductUpId" disabled>
                                    </div>

                                    <div class="col-12 col-lg-2 d-flex flex-column ">
                                        <label class="form-label" for="">Shop Name</label>
                                        <select class="form-select border-primary" id="UpdateProdShop" disabled>
                                            <option value="0">Select Shop</option>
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
                                    <input type="text" class="form-control border-primary" id="UpdateProdName">
                                </div>
                                <div class="col-12">
                                    <label for="" class="form-label">Product Description </label>
                                    <textarea type="text" class="form-control border-primary" id="UpdateProdDesc" row="1"></textarea>
                                </div>
                            </div>

                            <hr>
                            <div class="col-12 d-flex flex-column flex-lg-row gap-4 justify-content-center align-items-center">


                                <!-- Category -->

                                <div class="col-12 col-lg-2 d-flex flex-column mb-3">
                                    <label class="form-label" for="">Category</label>
                                    <select class="form-select border-primary" id="UpdateProdCat">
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
                                    <select class="form-select border-primary" id="UpdateProdBrandd">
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
                                    <select class="form-select border-primary" id="UpdateProdColored">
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
                                    <select class="form-select border-primary" id="UpdateProdSizeed">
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
                                    <select class="form-select border-primary" id="UpdateProdVersiion">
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
                                <img src="" class="col-7 col-lg-2 prodimg" id="ProdUpdateImgTag">
                            </div>

                            <div class="col-12 mb-3 d-flex flex-column">
                                <label class="form-label" for="">Product Image</label>
                                <input class="form-control border-primary" type="file" id="UpdateProdImage" onchange="UpdateProductimg();">
                            </div>

                            <hr>

                            <div class="col-12 d-flex flex-column flex-lg-row mb-3 gap-3 justify-content-center">
                                <div class="col-12 col-lg-3">
                                    <label for="" class="form-label">Meterial</label>
                                    <input type="text" class="form-control border-primary" placeholder="Please Enter Your Product Meterial" id="UpProMeterial">
                                </div>
                                <div class="col-12 col-lg-3">
                                    <label for="" class="form-label">Version</label>
                                    <input type="text" class="form-control border-primary" placeholder="Please Enter Your Product Version" id="UpProVersion">
                                </div>
                                <div class="col-12 col-lg-3">
                                    <label for="" class="form-label">Capability</label>
                                    <input type="text" class="form-control border-primary" placeholder="Please Enter Your Product Capability" id="UpProCapability">
                                </div>
                            </div>

                            <div class="col-12 mb-3">
                                <label for="" class="form-label">Sub Description</label>
                                <textarea class="form-control border-primary" rows="1" name="" id="UpSubDesc" placeholder="Please Enter Your Product Sub Description"></textarea>
                            </div>
                            <di class="col-12 mb-4">
                                <h3>Description Image</h3>
                            </di>
                            <div class="col-12 d-flex flex-column flex-lg-row justify-content-center align-items-center mt-5 mb-3 gap-1">
                                <div class="col-6 col-lg-3 subimgbody d-flex justify-content-center align-items-center flex-column mb-3 gap-2">
                                    <label for="" class="form-label">Image 1</label>
                                    <img src="" alt="" class=" subupimg" id="UpSubImage1">
                                    <input type="file" class="form-control border-primary col-12 col-lg-2" id="UpsubTagimg1" onchange="UpdateProductDesSubImg1();">
                                </div>
                                <div class="col-6 col-lg-3 subimgbody d-flex justify-content-center align-items-center flex-column mb-3 gap-2">
                                    <label for="" class="form-label">Image 2</label>
                                    <img src="" alt="" class="subupimg" id="UpSubImage2">
                                    <input type="file" class="form-control border-primary col-12 col-lg-2" id="UpsubTagimg2" onchange="UpdateProductDesSubImg2();">
                                </div>
                                <div class="col-6 col-lg-3 subimgbody d-flex justify-content-center align-items-center flex-column mb-3 gap-2">
                                    <label for="" class="form-label">Image 3</label>
                                    <img src="" alt="" class=" subupimg" id="UpSubImage3">
                                    <input type="file" class="form-control border-primary col-12 col-lg-2" id="UpsubTagimg3" onchange="UpdateProductDesSubImg3();">
                                </div>
                                <div class="col-6 col-lg-3 subimgbody d-flex justify-content-center align-items-center flex-column mb-3 gap-2">
                                    <label for="" class="form-label">Image 4</label>
                                    <img src="" alt="" class="subupimg" id="UpSubImage4">
                                    <input type="file" class="form-control border-primary col-12 col-lg-2" id="UpsubTagimg4" onchange="UpdateProductDesSubImg4();">
                                </div>
                                
                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-success" onclick="AdmUpdateProducts();">Update</button>
                        </div>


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

            .subupimg{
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
