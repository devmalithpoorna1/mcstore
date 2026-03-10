<?php

include "connection.php";
session_start();
if (isset($_SESSION["user"])) {
    $userid =  $_SESSION["user"]["id"];
    $useremi =  $_SESSION["user"]["email"];

    $userrs = Database::search("SELECT * FROM `user` WHERE `id`='$userid' AND `email`='$useremi' ");
    $usernum = $userrs->num_rows;
    $userdata = $userrs->fetch_assoc();

    $ohrs = Database::search("SELECT * FROM `order_details` WHERE `user_id`='$userid'");
    $ohnum = $ohrs->num_rows;
    if ($ohnum < 0) {
        header("Location:home.php");
    }
    $ohnudata = $ohrs->fetch_assoc();

?>



    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Invoces | MC STORE</title>


        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="css/responsive.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link rel="stylesheet" href="css/framework/bootstrap.min.css">
        <link rel="stylesheet" href="css/framework/swiper-bundle.min.css">
    </head>

    <body>

        <section class="invoicemainsec">
            <div class="invoicesecsec">
                <div class="col-12 d-flex justify-content-center align-items-center flex-column">



                    <div class="col-12 d-flex justify-content-center align-items-center mb-2" style="margin-top: 30px;">
                        <h3 class="fw-bold fs-1">Product Invoice </h3>
                    </div>

                    <div class="col-12  d-flex justify-content-center align-items-center mb-2">
                        <div class="col-10 d-flex justify-content-center align-items-center">
                            <div class="col-12 d-flex flex-column flex-lg-row justify-content-between align-items-center gap-1">
                                <div class="col-12 col-lg-2">
                                    <button class="btn btn-danger col-12" onclick="history.back();"><i class="fa-solid fa-arrow-right-from-bracket fa-flip-horizontal mx-1"></i>Back</button>
                                </div>
                                <div class="col-12 col-lg-2">
                                    <button class="btn btn-primary col-12" onclick="InvoPrint();"><i class="fa-solid fa-print mx-1"></i></i>Save Invoice</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 d-flex flex-column justify-content-center align-items-center gap-lg-5" id="InvoicePrintArea">


                        <?php
                        $ohwrs = Database::search("SELECT * FROM `order_details` WHERE `user_id`='$userid'");
                        $ohwnum = $ohwrs->num_rows;
                        for ($i = 0; $i < $ohwnum; $i++) {
                            $ohdata = $ohwrs->fetch_assoc();


                        ?>
                            <div class="col-10 d-flex justify-content-center align-items-center">
                                <div class="col-12 d-flex flex-column justify-content-center align-items-center card card-body">



                                    <div class="col-12 d-flex justify-content-between align-items-center">
                                        <div class="col-6 d-flex justify-content-start align-items-center">
                                            <h1 class="fw-bold">INVOICE</h1>
                                        </div>
                                        <div class="col-6 d-flex flex-column justify-content-center align-items-end">

                                            <div class="col-12 d-flex justify-content-center align-content-center flex-column flex-lg-row">
                                                <h6 class=" text-center text-black fw-bold">Date :</h6>
                                                <h6 class="text-secondary text-center mx-1"><?php echo ($ohdata["order_date"]) ?></h6>
                                            </div>
                                            <div class="col-12 d-flex justify-content-center align-content-center flex-column flex-lg-row">
                                                <h6 class=" text-center text-black fw-bold">Invoice No :</h6>
                                                <h6 class="text-secondary text-center mx-1"><?php echo ($ohdata["order_id"]) ?></h6>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12 d-flex flex-column flex-lg-row justify-content-center align-items-center gap-1 mb-2">

                                        <div class="col-12 col-lg-5 d-flex flex-column justify-content-center align-items-center card card-body border border-2 border-info">
                                            <div class="col-12 d-flex justify-content-center justify-content-lg-start align-items-center">
                                                <h3 class="fw-bold">Bill To :</h3>
                                            </div>
                                            <div class="col-12 d-flex justify-content-center align-items-center">
                                                <h4 class="fw-bold"><?php echo ($ohdata["shop_name"]) ?></h4>
                                            </div>
                                            <div class="col-12 d-flex justify-content-center align-items-center">
                                                <h6 class="fw-bold"><?php echo ($ohdata["address"]) ?></h6>
                                            </div>
                                        </div>


                                        <div class="col-12 col-lg-5 d-flex flex-column justify-content-center align-items-center card card-body border border-2 border-info ">
                                            <div class="col-12 d-flex justify-content-center justify-content-lg-start align-items-center">
                                                <h3 class="fw-bold">Payable to :</h3>
                                            </div>
                                            <div class="col-12 d-flex justify-content-center align-items-center">
                                                <h4 class="fw-bold"><?php echo ($userdata["first_name"] . "" . $userdata["last_name"]) ?></h4>
                                            </div>
                                            <?php
                                            $orderhisid = $ohdata["oder_history_id"];
                                            $uaddrs = Database::search("SELECT * FROM `order_address` WHERE `user_id`='" . $userdata["id"] . "' AND `oder_history_id`='$orderhisid'");
                                            if ($uaddrs->num_rows > 0) {
                                                $uadddata = $uaddrs->fetch_assoc();

                                            ?>
                                                <div class="col-12 d-flex justify-content-center align-items-center">
                                                    <h6 class="fw-bold"><?php echo ($uadddata["address"]) ?></h6>
                                                </div>
                                            <?php
                                            }
                                            ?>
                                        </div>

                                    </div>
                                    <!-- Table start-->

                                    <div class="col-12 d-flex justify-content-center align-items-center">
                                        <div class="col-12 d-flex justify-content-center align-items-center table-responsive">
                                            <table class="table table-striped">
                                                <thead>
                                                    <tr class="table-primary">
                                                        <th>No</th>
                                                        <th>Product Image</th>
                                                        <th>Product Name</th>
                                                        <th>QTY</th>
                                                        <th>Price</th>
                                                        <th>Total</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr class="table-info">
                                                        <td class="col-1"><?php echo ($ohdata["ohistoryid"]) ?></td>
                                                        <td class="col-2"><img src="<?php echo ($ohdata["prodimg"]) ?>" alt="" class=" rounded-5 border border-2 border-primary" height="40px"></td>
                                                        <td><?php echo ($ohdata["name"]) ?></td>
                                                        <td><?php echo ($ohdata["qty"]) ?></td>
                                                        <td><?php echo ($ohdata["price"]) ?></td>
                                                        <td><?php echo ($ohdata["price"] * $ohdata["qty"]) ?></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <!-- Table end -->

                                    <div class="col-12 d-flex justify-content-center align-items-center">
                                        <div class="col-12 d-flex flex-column flex-lg-row justify-content-center justify-content-lg-around align-content-center flex-column-reverse">
                                            <div class="col-12 col-lg-2 d-flex  justify-content-center justify-content-lg-start align-items-center">
                                                <h4 class="fw-bold">Thank You</h4>
                                            </div>
                                            <div class="col-12 col-lg-9 d-flex flex-column  justify-content-center justify-content-lg-end align-items-center">
                                                <div class="col-12 d-flex  justify-content-end align-items-center align-items-lg-end">
                                                    <h6 class="fw-bold">Sub Total : </h6>
                                                    <h6 class="mx-1"><?php echo ($ohdata["price"] * $ohdata["qty"]) ?></h6>
                                                </div>
                                                <div class="col-12 d-flex  justify-content-end align-items-center align-items-lg-end">
                                                    <h6 class="fw-bold">Shipping Fee :</h6>
                                                    <h6 class="mx-1">450</h6>
                                                </div>
                                                <div class="col-12 d-flex justify-content-end align-items-center align-items-lg-end">
                                                    <h6 class="fw-bold">Net Total :</h6>
                                                    <h6 class="mx-1"><?php echo ($ohdata["amount"]) ?></h6>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 d-flex justify-content-start align-items-center">
                                        <div class="col-12 d-flex justify-content-start align-items-center ">
                                            <div class="col-12 d-flex justify-content-start align-items-center">
                                                <img src="img/sitelogo/MC-removebg.png" alt="" class="invocicopyimg" height="90px">
                                                <h3 class="fw-bold fs-3 text-secondary">MC STORE</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php
                        }
                        ?>
                    </div>






                </div>
            </div>
        </section>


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