<?php include "connection.php";
session_start();
if (isset($_SESSION["user"])) {
    $userid = $_SESSION["user"]["id"];
    $useremi = $_SESSION["user"]["email"];
    $rs = Database::search("SELECT * FROM  `user` WHERE `id`='$userid' AND `email`='$useremi'");

    if ($rs->num_rows < 1) {
        header("Location:signin.php");
    }
    $user = $rs->fetch_assoc();
?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo ($user["first_name"]) ?>'s Profile | MC STORE</title>
        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="css/framework/bootstrap.min.css">
    </head>

    <body>

        <?php
        include "header.php";
        ?>

        <section class="useprosec">
            <div class="userprosecsec">
                <div class="col-12 d-flex justify-content-center align-items-center">
                    <div class="col-11 d-flex justify-content-center align-items-center">
                        <div class="col-12 d-flex justify-content-center align-items-center flex-column">

                            <div class="col-12 d-flex justify-content-center justify-content-lg-evenly align-items-center flex-column" style="margin-top: 120px;">

                                <div class="col-12 d-none">
                                    <input type="number" class="form-control d-none" value="<?php echo ($user["id"]) ?>" id="UprofileUserId" disabled>
                                </div>

                                <div class="col-3 col-lg-1">

                                    <?php
                                    $UserProfile = "assets/profile/user.png";
                                    if (isset($user["userimg"]) && !empty($user["userimg"])) {
                                        $UserProfile = $user["userimg"];
                                    }
                                    ?>
                                    <img src="<?php echo ($UserProfile) ?>" alt="" class="col-12 mb-2" id="UserProImgTag" style="border-radius: 100px; border: 4px double blue;">
                                </div>
                                <div class="col-5 mb=2">
                                    <label for="" class="form-label fw-bold text-primary">Profile Image</label>
                                    <input type="file" class="form-control border border-2 border-primary" id="userimg" value="<?php echo ($UserProfile) ?>" onchange="UserProfilePicture();">
                                </div>
                                <div class="col-5 mt-2">
                                    <button for="" class="btn btn-primary fw-bold text-info col-12" onclick="UserProImgUpdate();">Update Image</button>
                                </div>
                            </div>
                            <div class="col-12">
                                <hr>
                            </div>
                            <div class="col-12 d-flex justify-content-center align-items-center flex-column flex-lg-row mb-2 gap-2">
                                <div class="col-11 col-lg-4">
                                    <label for="" class="form-label fw-bold text-primary">First Name</label>
                                    <input type="name" class="form-control fw-bold border border-2 border-primary" placeholder="Enter Your First Name" id="UserProFname" value="<?php echo ($user["first_name"]) ?>">
                                </div>
                                <div class="col-11 col-lg-4">
                                    <label for="" class="form-label fw-bold text-primary">Last Name</label>
                                    <input type="name" class="form-control fw-bold border border-2 border-primary" placeholder="Enter Your Last Name" id="UserProLname" value="<?php echo ($user["last_name"]) ?>">
                                </div>
                            </div>
                            <div class="col-12 d-flex justify-content-center align-items-center flex-column flex-lg-row mb-2 gap-2">
                                <div class="col-11 col-lg-4">
                                    <label for="" class="form-label fw-bold text-primary">Email Address</label>
                                    <input type="email" class="form-control fw-bold border border-2 border-primary" placeholder="Enter Your Email Address" id="UserProEmail" value="<?php echo ($user["email"]) ?>">
                                </div>
                                <div class="col-11 col-lg-4">
                                    <label for="" class="form-label fw-bold text-primary">Mobile Number</label>
                                    <input type="number" class="form-control fw-bold border border-2 border-primary" placeholder="Enter Your Mobile Number" id="UserProMobile" value="<?php echo ($user["mobile"]) ?>">
                                </div>
                            </div>
                            <div class="col-12 d-flex justify-content-center align-items-center flex-column flex-lg-row mb-2 gap-2">
                                <div class="col-11 col-lg-2">

                                    <?php

                                    $uAddressRs = Database::search("SELECT * FROM user_address WHERE user_id = '$userid' ");



                                    $address = "";
                                    $city = "";
                                    $postalCode = "";
                                    $useProvince = "";
                                    $useDistrict = "";

                                    if ($uAddressRs->num_rows > 0) {
                                        $uaddress = $uAddressRs->fetch_assoc();

                                        $address = $uaddress["address"];
                                        $city = $uaddress["city"];
                                        $postalCode = $uaddress["postal_code"];
                                        $useProvince = $uaddress["provinces_id"];
                                        $useDistrict = $uaddress["districts_id"];
                                    }

                                    ?>


                                    <label for="" class="form-label fw-bold text-primary"> Province</label>
                                    <select class="form-select fw-bold border border-2 border-primary" id="UserProProvi">
                                        <?php
                                        $UserProRs = Database::search("SELECT * FROM `provinces` WHERE `id` = '$useProvince'");
                                        $UsePovnum = $UserProRs->num_rows;
                                        ?>
                                        <?php

                                        if ($UsePovnum > 0) {
                                            $Province = $UserProRs->fetch_assoc();
                                        ?>
                                            <option value="<?php echo ($Province['id']) ?>"><?php echo ($Province['name_en']) ?>-<?php echo ($Province['name_si']) ?></option>
                                        <?php
                                        } else {
                                        ?>
                                            <option>Please Select Province</option>
                                        <?php
                                        }

                                        $rs = Database::search("SELECT * FROM `provinces`");
                                        $num = $rs->num_rows;
                                        for ($x = 0; $x < $num; $x++) {
                                            $d = $rs->fetch_assoc();
                                        ?>
                                            <option value="<?php echo ($d["id"]); ?>"><?php echo ($d["name_en"]); ?>-<?php echo ($d["name_si"]); ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-11 col-lg-2">
                                    <label for="" class="form-label fw-bold text-primary"> District</label>
                                    <select class="form-select fw-bold border border-2 border-primary" id="UserProDis">
                                        <?php
                                        $UserDriRs = Database::search("SELECT * FROM `districts` WHERE `id` = '$useDistrict'");
                                        $UseDisnum = $UserDriRs->num_rows;

                                        ?>
                                        <?php
                                        if ($UseDisnum > 0) {
                                            $District = $UserDriRs->fetch_assoc();
                                        ?>
                                            <option value="<?php echo ($District['id']) ?>"><?php echo ($District['name_en']) ?>-<?php echo ($District['name_si']) ?></option>
                                        <?php
                                        } else {
                                        ?>
                                            <option>Please Select Districts</option>
                                        <?php
                                        }

                                        $rs = Database::search("SELECT * FROM `districts`");
                                        $num = $rs->num_rows;
                                        for ($x = 0; $x < $num; $x++) {
                                            $d = $rs->fetch_assoc();
                                        ?>
                                            <option value="<?php echo ($d["id"]); ?>"><?php echo ($d["name_en"]); ?>-<?php echo ($d["name_si"]); ?></option>

                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>


                                <div class="col-11 col-lg-2">
                                    <label for="" class="form-label fw-bold text-primary"> City</label>
                                    <input type="text" class="form-control fw-bold border border-2 border-primary" id="uprocity" placeholder="Enter Your Home Town" value="<?php echo ($city) ?>">
                                </div>
                                <div class="col-11 col-lg-2">
                                    <label for="" class="form-label fw-bold text-primary"> Postal Code</label>
                                    <input type="number" class="form-control fw-bold border border-2 border-primary" id="UserProPcode" placeholder="Enter Your Postal Code" value="<?php echo ($postalCode) ?>">
                                </div>
                            </div>
                            <div class="col-12 d-flex justify-content-center align-items-center flex-column flex-lg-row mb-2 gap-2">
                                <div class="col-11 col-lg-8">
                                    <label for="" class="form-label fw-bold text-primary">Shop/Home Address</label>
                                    <input type="email" class="form-control fw-bold border border-2 border-primary" placeholder="Enter Your Shop/Home Address" id="UserProAddress" value="<?php echo ($address) ?>">
                                </div>
                            </div>
                            <div class="col-8 d-flex justify-content-end align-items-center flex-lg-row mb-2 gap-2 flex-column-reverse">
                                <div class="col-11 col-lg-2">
                                    <button class="btn btn-warning col-12 fw-bold" onclick="UserRemoveAcc();" disabled>Remove Account</button>
                                </div>
                                <div class="col-11 col-lg-2">
                                    <a href="UserProfileSignout.php" class="btn btn-danger col-12 fw-bold">Sign Out</a>
                                </div>
                                <div class="col-11 col-lg-2">
                                    <button class="btn btn-primary col-12 fw-bold" onclick="UserProfileUpdate();">Update</button>
                                </div>
                            </div>




                        </div>
                    </div>
                </div>
            </div>
        </section>


        <script src="js/script.js"></script>
        <script src="js/framwork/bootstrap.bundle.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </body>

    </html>
<?php
} else {
    header("Location:signin.php");
}
?>