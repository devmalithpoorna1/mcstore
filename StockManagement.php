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
        <title>Stock Management | MC STORE</title>
        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="css/animation.css">
        <link rel="stylesheet" href="css/framework/bootstrap.min.css">
    </head>

    <body onload="AdmStockLoade(1)" class="bg-black">



        <?php
        include "AdminHeader.php";
        ?>

        <section class="adminstocksec d-flex flex-column">

            <div class="adsstock-body col-12 d-flex flex-column justify-content-center align-items-center mb-2 mt-1">
                <h1 class="ad1title">MC STORE</h1>
                <h2 class="ad2title">Stock Management</h2>
            </div>

            <div class="col-12 d-flex justify-content-center align-items-center ">
                <div class="col-2 p-2 d-none d-lg-block d-md-none">
                    <div class="col-12 d-flex flex-column  justify-content-center align-items-center"">
                        <div class=" col-12 mb-2 d-none" id="AdminStockError">
                        <div class="col-12 alert alert-danger text-center" id="AdminStockError2">

                        </div>
                    </div>

                    <div class="col-12 mb-2 >
                            <label for="" class=" form-label">Shop Name</label>
                        <select class="form-select" name="" id="AdStoShopName" onchange="AddStockProductView();">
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
                    <div class="col-12 mb-2" id="AdStoShoCliLoaPro">


                    </div>
                    <div class="col-12 mb-2">
                        <label for="" class="form-label">Quantity </label>
                        <input type="number" class="form-control" id="AdStockQty" placeholder="Enter Quantitys">
                    </div>
                    <div class="col-12 mb-2">
                        <label for="" class="form-label">Price</label>
                        <input type="number" class="form-control" id="AdStoPrice" placeholder="Enter Price">
                    </div>
                    <div class="col-12 mb-2 mt-4">

                        <button class="btn btn-outline-dark w-100" onclick="AdminStockAdd();">Add Stock</button>
                    </div>


                </div>
            </div>

            <div class="col-12 col-lg-10  justify-content-center align-items-center d-flex flex-column px-3">
                <div class="col-12 d-flex justify-content-center align-items-center d-block d-lg-none">
                    <div class="col-5 d-flex justify-content-center align-items-center">
                        <button class="btn btn-outline-dark col-12" data-bs-toggle="modal" data-bs-target="#AdminStockAdd">Add Stock</button>
                    </div>
                </div>

                <div class="col-12 d-flex flex-column justify-content-center align-items-center">

                    <div class="col-12 d-flex justify-content-center align-items-center mb-3 ">
                        <h4 class="fw-bold">Stock List</h4>
                    </div>

                    <div class="col-12 d-flex justify-content-center align-items-center AdminStockList px-1 ">
                        <div class="col-12  p-3 table-responsive" id="StockListTableBody">

                        </div>
                    </div>



                </div>

            </div>




            </div>

        </section>
        <!-- Modal -->
        <div class="modal fade" id="AdminStockAdd" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Stock</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="col-12 d-flex flex-column">
                            <div class="col-12 d-none" id="ModelAddStockErorr">
                                <div class="col-12 alert alert-danger text-center" id="ModelAddStockErorr2"></div>
                            </div>

                            <div class="col-12">
                                <label for="" class="form-label">Shop Name</label>
                                <select name="" id="ModalAdShopName" class="form-select" onchange="ModalAddStockShops();">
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


                            <div class="col-12" id="ModalProdoLoadBody">
                            
                            </div>

                            <div class="col-12">
                                <label for="" class="form-label">Quantity</label>
                                <input name="" id="ModalAdQuantity" class="form-control" placeholder="Enter Quantitys">
                                    
                            </div>
                            <div class="col-12">
                                <label for="" class="form-label">Price</label>
                                <input name="" id="ModalAdPrice" class="form-control" placeholder="Enter Price">
                                    
                            </div>




                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" onclick="ModalAdAdStock();">Add Stock</button>
                    </div>
                </div>
            </div>

            <style>



            </style>

            <script src="js/script.js"></script>
            <script src="js/framwork/bootstrap.bundle.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </body>

    </html>
<?php
} else {
    header("Location:AdminSignin.php");
}
?>