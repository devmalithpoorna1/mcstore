<?php
include "connection.php";
session_start();
if (isset($_SESSION["user"])) {
    $userid = $_SESSION["user"]["id"];
    $useremi = $_SESSION["user"]["email"];

    $userrs = Database::search("SELECT * FROM `user` WHERE `id`='$userid' AND `email`='$useremi'");
    if ($userrs->num_rows < 1) {
        header("Location:signin.php");
    }
    $user = $userrs->fetch_assoc();
?>


    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo ($user["first_name"]) ?>'s ORDERS | MC STORE</title>

        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="css/responsive.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link rel="stylesheet" href="css/framework/bootstrap.min.css">
        <link rel="stylesheet" href="css/framework/swiper-bundle.min.css">
    </head>

    <body onload="UseHisProLoa(1);">


        <?php
        include "header.php";
        ?>

        <section class="orderhimainsec">
            <div class="ordersecsecbody">
                <div class="col-12 d-flex justify-content-center align-items-center">
                    <div class="col-12 d-flex flex-column justify-content-center align-items-center">


                        <div class="usm-tit-body col-12 d-flex  justify-content-center justify-content-lg-between align-items-center mb-3">
                            <div class="col-4  d-flex  justify-content-start align-items-center ">
                                <img src="<?php echo ($user["userimg"]) ?>" alt="" class="mx-2" height="40px" style="border-radius: 100px; border: 2px solid blue;">
                                <span class="fw-bold d-none d-lg-block"><?php echo ($user["first_name"]) ?><?php echo ($user["last_name"]) ?></span>
                            </div>
                            <div class="col-7  d-flex  justify-content-start align-items-center">
                                <h1 class="ad1title">My Orders</h1>
                            </div>

                        </div>

                        <?php
                        $orderitlis = Database::search("SELECT * FROM `order_details` WHERE `user_id`='$userid'");
                        $data = $orderitlis->num_rows;
                        if ($data > 0) {
                        ?>
                            <div class="col-12 d-flex justify-content-center aling-align-items-center">
                                <div class="col-10 d-flex justify-content-center aling-align-items-center">
                                    <div class="col-12 d-flex justify-content-center aling-align-items-center flex-column card card-body rounded-3">
                                        <div class="col-12 d-flex justify-content-between aling-align-items-center ">
                                            <h3 class="fw-bold fs-5 text-secondary">Order History</h3>
                                            <a href="UserAllInvoice.php" class="fw-bold btn btn-danger">invoices</a>
                                        </div>
                                        <div class="col-12">
                                            <hr>
                                        </div>

                                        <div class="col-12  d-flex justify-content-center align-items-center flex-column gap-2" id="orderhisArea">

                                            
                                        </div>
                                    </div>
                                </div>
                            </div>

                        <?php
                        } else {
                        ?>
                            <div class="col-12 d-flex justify-content-center align-items-center">

                                <div class="col-11 d-flex justify-content-center align-items-center ">

                                    <div class="col-12  d-flex justify-content-center align-items-center flex-column">
                                        <div class="col-12 d-flex justify-content-center align-items-center">
                                            <div class="col-8 col-lg-4 d-flex justify-content-center align-items-center">
                                                <img src="img/site-img/sitesecimg/orderhistory.png" alt="" class="col-12 col-lg-6">
                                            </div>
                                        </div>
                                        <div class="col-12 d-flex justify-content-center align-items-center">
                                            <h1 class="fw-bold fs-1  fa-fade text-secondary-emphasis"> Empty Order History</h1>
                                        </div>
                                        <div class="col-12 d-flex justify-content-center align-items-center">
                                            <div class="col-7 col-lg-4 d-flex justify-content-center align-items-center">
                                                <a href="home.php" class=" btn btn-outline-primary fw-bold fs-3 col-12"> <i class="fa-solid fa-bag-shopping fa-shake"></i> Continue Shoping</a>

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