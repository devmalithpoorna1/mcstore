<?php
include "connection.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delevery Managment | MC STORE</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="css/framwork/bootstrap.min.css">
</head>

<body>
    <?php
    include "AdminHeader.php";
    ?>

    <section class="admin-dash-sec">
        <div class="col-12 d-flex flex-column justify-content-center align-items-center">
            <div class="adselti-body col-12 d-flex flex-column justify-content-center align-items-center mb-3">
                <h1 class="ad1title">MC STORE</h1>
                <h2 class="ad2title">Delevery Management</h2>
            </div>


            <div class="col-12 d-flex justify-content-center align-items-center">
                <div class="col-10 d-flex justify-content-center align-items-center delebody p-2">
                    <div class="col-12 d-flex justify-content-center align-items-center">
                        <div class="row col-12 justify-content-center align-items-center gap-2">


                            <?php
                            $delefers = Database::search("SELECT * FROM `delevery` WHERE `provinces_id`='1'");
                            $delefedate = $delefers->fetch_assoc();
                            ?>
                            <!-- Western -->
                            <div class="col-5 col-lg-2 mb-2 d-flex flex-column">
                                <label for="" class="form-label fs-6 fw-bold">Wester</label>
                                <input type="number" class="form control d-none" disabled value="<?php echo ($delefedate["del_id"]); ?>" id="westid">
                                <input type="number" class="form-control mb-2 border border-2 border-primary" id="westnam" placeholder="Enter Delevery Fee" required value="<?php echo ($delefedate["del_fee"]) ?>">
                                <button class="btn btn-outline-dark col-12" type="submit" onclick="West();">Update</button>
                            </div>
                            <?php

                            ?>

                            <?php
                            $delefers = Database::search("SELECT * FROM `delevery` WHERE `provinces_id`='2'");
                            $delefedate = $delefers->fetch_assoc();
                            ?>
                            <!-- cetral -->
                            <div class="col-5 col-lg-2 mb-2 d-flex flex-column">
                                <label for="" class="form-label fs-6 fw-bold">Central</label>
                                <input type="number" class="form control d-none" disabled value="<?php echo ($delefedate["del_id"]); ?>" id="centid">
                                <input type="number" class="form-control mb-2 border border-2 border-primary" id="centnam" placeholder="Enter Delevery Fee" required value="<?php echo ($delefedate["del_fee"]) ?>">
                                <button class="btn btn-outline-dark col-12" type="submit" onclick="Cntra();">Update</button>
                            </div>
                            <?php

                            ?>

                            <?php
                            $delefers = Database::search("SELECT * FROM `delevery` WHERE `provinces_id`='3'");
                            $delefedate = $delefers->fetch_assoc();
                            ?>
                            <!-- South -->
                            <div class="col-5 col-lg-2 mb-2 d-flex flex-column">
                                <label for="" class="form-label fs-6 fw-bold">Southern</label>
                                <input type="number" class="form control d-none" disabled value="<?php echo ($delefedate["del_id"]); ?>" id="soutid">
                                <input type="number" class="form-control mb-2 border border-2 border-primary" id="soutnam" placeholder="Enter Delevery Fee" required value="<?php echo ($delefedate["del_fee"]) ?>">
                                <button class="btn btn-outline-dark col-12" type="submit" onclick="South();">Update</button>
                            </div>
                            <?php

                            ?>
                            <?php
                            $delefers = Database::search("SELECT * FROM `delevery` WHERE `provinces_id`='4'");
                            $delefedate = $delefers->fetch_assoc();
                            ?>
                            <!-- North Western -->
                            <div class="col-5 col-lg-2 mb-2 d-flex flex-column">
                                <label for="" class="form-label fs-6 fw-bold">North Western</label>
                                <input type="number" class="form control d-none" disabled value="<?php echo ($delefedate["del_id"]); ?>" id="ntweid">
                                <input type="number" class="form-control mb-2 border border-2 border-primary" id="ntwenam" placeholder="Enter Delevery Fee" required value="<?php echo ($delefedate["del_fee"]) ?>">
                                <button class="btn btn-outline-dark col-12" type="submit" onclick="Nowest();">Update</button>
                            </div>
                            <?php

                            ?>
                            <?php
                            $delefers = Database::search("SELECT * FROM `delevery` WHERE `provinces_id`='5'");
                            $delefedate = $delefers->fetch_assoc();
                            ?>
                            <!-- Sabaragamuwa -->
                            <div class="col-5 col-lg-2 mb-2 d-flex flex-column">
                                <label for="" class="form-label fs-6 fw-bold">Sabaragamuwa</label>
                                <input type="number" class="form control d-none" disabled value="<?php echo ($delefedate["del_id"]); ?>" id="subid">
                                <input type="number" class="form-control mb-2 border border-2 border-primary" id="subnam" placeholder="Enter Delevery Fee" required value="<?php echo ($delefedate["del_fee"]) ?>">
                                <button class="btn btn-outline-dark col-12" type="submit" onclick="suber();">Update</button>
                            </div>
                            <?php

                            ?>
                            <?php
                            $delefers = Database::search("SELECT * FROM `delevery` WHERE `provinces_id`='6'");
                            $delefedate = $delefers->fetch_assoc();
                            ?>
                            <!-- Eastern -->
                            <div class="col-5 col-lg-2 mb-2 d-flex flex-column">
                                <label for="" class="form-label fs-6 fw-bold">Eastern</label>
                                <input type="number" class="form control d-none" disabled value="<?php echo ($delefedate["del_id"]); ?>" id="eastid">
                                <input type="number" class="form-control mb-2 border border-2 border-primary" id="eastnam" placeholder="Enter Delevery Fee" required value="<?php echo ($delefedate["del_fee"]) ?>">
                                <button class="btn btn-outline-dark col-12" type="submit" onclick="East();">Update</button>
                            </div>
                            <?php

                            ?>
                            <?php
                            $delefers = Database::search("SELECT * FROM `delevery` WHERE `provinces_id`='7'");
                            $delefedate = $delefers->fetch_assoc();
                            ?>
                            <!-- Uva -->
                            <div class="col-5 col-lg-2 mb-2 d-flex flex-column">
                                <label for="" class="form-label fs-6 fw-bold">Uva</label>
                                <input type="number" class="form control d-none" disabled value="<?php echo ($delefedate["del_id"]); ?>" id="uvaid">
                                <input type="number" class="form-control mb-2 border border-2 border-primary" id="uvanam" placeholder="Enter Delevery Fee" required value="<?php echo ($delefedate["del_fee"]) ?>">
                                <button class="btn btn-outline-dark col-12" type="submit" onclick="Uva();">Update</button>
                            </div>
                            <?php

                            ?>
                            <?php
                            $delefers = Database::search("SELECT * FROM `delevery` WHERE `provinces_id`='8'");
                            $delefedate = $delefers->fetch_assoc();
                            ?>
                            <!-- North Central -->
                            <div class="col-5 col-lg-2 mb-2 d-flex flex-column">
                                <label for="" class="form-label fs-6 fw-bold">North Central</label>
                                <input type="number" class="form control d-none" disabled value="<?php echo ($delefedate["del_id"]); ?>" id="ntceid">
                                <input type="number" class="form-control mb-2 border border-2 border-primary" id="nycenam" placeholder="Enter Delevery Fee" required value="<?php echo ($delefedate["del_fee"]) ?>">
                                <button class="btn btn-outline-dark col-12" type="submit" onclick="NoCentra();">Update</button>
                            </div>
                            <?php

                            ?>
                            <?php
                            $delefers = Database::search("SELECT * FROM `delevery` WHERE `provinces_id`='9'");
                            $delefedate = $delefers->fetch_assoc();
                            ?>
                            <!-- Northern -->
                            <div class="col-5 col-lg-2 mb-2 d-flex flex-column">
                                <label for="" class="form-label fs-6 fw-bold">Northern</label>
                                <input type="number" class="form control d-none" disabled value="<?php echo ($delefedate["del_id"]); ?>" id="notid">
                                <input type="number" class="form-control mb-2 border border-2 border-primary" id="notnam" placeholder="Enter Delevery Fee" required value="<?php echo ($delefedate["del_fee"]) ?>">
                                <button class="btn btn-outline-dark col-12" type="submit" onclick="North();">Update</button>
                            </div>
                            <?php

                            ?>

                        </div>
                    </div>
                </div>
            </div>


        </div>
    </section>
    <style>
        .admin-dash-sec {
            background-image: url("img/background/adminpanelbg.jpg");
            background-repeat: no-repeat;
            background-size: cover;
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="js/script.js"></script>
    <script src="js/framwork/bootstrap.bundle.js"></script>
</body>

</html>