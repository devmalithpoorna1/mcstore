<div class="col-12 flex-wrap d-flex justify-content-center align-items-center gap-2">
    <?php
    include "connection.php";

    // new
    $userpage = 1;

    if (isset($_GET["userpage"]) && $_GET["userpage"] > 1) {
        $userpage = $_GET["userpage"];
    }

    $rs = Database::search("SELECT * FROM `user` WHERE `user_type_id`='1'");

    $num = $rs->num_rows;

    $userresultsperPage = 9;
    $numofpage = ceil($num / $userresultsperPage);
    $pageresult = ($userpage - 1) * $userresultsperPage;

    $rs2 = Database::search("SELECT * FROM `user` WHERE `user_type_id`='1' LIMIT $userresultsperPage OFFSET $pageresult");
    $num2 = $rs2->num_rows;

    for ($x = 0; $x < $num2; $x++) {
        $row = $rs2->fetch_assoc();

        $uid = $row["id"];
    ?>
        <div class="usmangecard">
            <div class="col-12 d-flex justify-content-center align-items-center">
                <?php
                $UserProfile = "assets/profile/user.png";
                if (isset($row["userimg"]) && !empty($row["userimg"])) {
                    $UserProfile = $row["userimg"];
                }
                ?>
                <img src="<?php echo ("$UserProfile") ?>" alt="" class="useadm-card-img">
            </div>
            <div class="col-12 d-flex justify-content-center align-items-center mb-4">
                <h5 class="fw-bold"><?php echo ($row["first_name"]) ?><?php echo ($row["last_name"]) ?></h5>
            </div>

            <div class="usadmcardsecbody">
                <div class="col-12 d-flex justify-content-center align-items-center">
                    <h5 class="cardtitleh1"><?php echo ($row["first_name"]) ?>&nbsp;<?php echo ($row["last_name"]) ?></h5>
                </div>

                <div class="col-12 d-flex justify-content-center align-items-center">
                    <h6 class="cardsectih6"><?php echo ($row["mobile"]) ?></h6>
                </div>
                <div class="col-12 d-flex justify-content-center align-items-center">
                    <h6 class="cardshopeh5 fw-bold text-primary" style="font-size: 0.8em;"><?php echo ($row["email"]) ?></h6>
                </div>

                <?php
                $addressrs = Database::search("SELECT * FROM `user_address` WHERE `user_id`='$uid' ");
                $addnum = $addressrs->num_rows;
                if ($addnum > 0) {
                    $addate = $addressrs->fetch_assoc();
                ?>
                    <div class="col-12 d-flex justify-content-around align-items-center">
                        <h6 class="cardsectih6 text-secondary" style="font-size: 0.8em;"><?php echo ($addate["address"]); ?></h6>
                    </div>
                <?php
                } else {
                ?>
                    <div class="col-12 d-flex justify-content-around align-items-center">
                        <h6 class="cardsectih6" style="font-size: 0.8em;">No Address</h6>
                    </div>
                <?php
                }

                ?>

                <?php
                $addrs = Database::search("SELECT * FROM `user_address` WHERE `user_id`='$uid' ");
                $addreate = $addrs->fetch_assoc();
                if ($addreate > 0) {
                    $proid = $addreate["provinces_id"];
                    $prors = Database::search("SELECT  * FROM `provinces` WHERE `id`='$proid'");
                    $pronum = $prors->num_rows;
                    if ($pronum > 0) {
                        $prodata = $prors->fetch_assoc();
                ?>
                        <div class="col-12 d-flex justify-content-around align-items-center">
                            <h6 class="cardsectih6 text-success-emphasis fw-bold" style="font-size: 0.8em;"><?php echo ($prodata["name_en"]); ?></h6>
                        </div>
                    <?php
                    } else {
                    ?>
                        <div class="col-12 d-flex justify-content-around align-items-center">
                            <h6 class="cardsectih6 text-danger fw-bold" style="font-size: 0.8em;">No Province</h6>
                        </div>
                    <?php
                    }
                } else {
                    ?>
                    <div class="col-12 d-flex justify-content-around align-items-center">
                        <h6 class="cardsectih6 text-danger fw-bold" style="font-size: 0.8em;">No Province</h6>
                    </div>
                <?php
                }

                ?>

                <?php
                $adddisrs = Database::search("SELECT * FROM `user_address` WHERE `user_id`='$uid' ");
                $addredate = $adddisrs->fetch_assoc();
                if ($addredate > 0) {
                    $disid = $addredate["districts_id"];
                    $disrs = Database::search("SELECT  * FROM `districts` WHERE `id`='$disid'");
                    $disnum = $disrs->num_rows;
                    if ($disnum > 0) {
                        $disdata = $disrs->fetch_assoc();
                ?>
                        <div class="col-12 d-flex justify-content-around align-items-center">
                            <h6 class="cardsectih6 text-success fw-bold" style="font-size: 0.8em;"><?php echo ($disdata["name_en"]); ?></h6>
                        </div>
                    <?php
                    } else {
                    ?>
                        <div class="col-12 d-flex justify-content-around align-items-center">
                            <h6 class="cardsectih6 text-danger fw-bold" style="font-size: 0.8em;">No Districts</h6>
                        </div>
                    <?php
                    }
                } else {
                    ?>
                    <div class="col-12 d-flex justify-content-around align-items-center">
                        <h6 class="cardsectih6 text-danger fw-bold" style="font-size: 0.8em;">No Districts</h6>
                    </div>
                <?php
                }

                ?>
                <div class="col-12 d-flex justify-content-around align-items-center">
                    <?php

                    if ($row["status"] == '1') {
                    ?>
                        <label class="admswitch">
                            <input type="checkbox" class="admcardinput" onclick="ChangeUserStatus(<?php echo ($row['id']); ?> , 0);">
                            <span class="admslider"></span>
                        </label>

                    <?php
                    } else {
                    ?>
                        <label class="secadmswitch">
                            <input type="checkbox" class="secadmcardinput" onclick="ChangeUserStatus(<?php echo ($row['id']); ?> , 1);">
                            <span class="secadmslider"></span>
                        </label>
                    <?php

                    }

                    ?>


                </div>
            </div>
        </div>
    <?php
    }
    ?>
</div>
<nav class="mt-3">
    <ul class="pagination justify-content-center" style="cursor: pointer;">


        <li class="page-item ">
            <a class="page-link" aria-label="Previous" <?php if ($userpage < $numofpage) ?> onclick="loadeUsers(<?php echo ($userpage - 1); ?>);" <?php ?>>
                Priviose
            </a>
        </li>
        <?php

        for ($i = 1; $i <= $numofpage; $i++) {
            if ($i == $userpage) {
        ?>


                <li class="page-item active"><a class="page-link" onclick="loadeUsers(<?php echo ($i); ?>)"><?php echo ($i); ?></a>
                </li>
            <?php
            } else {
            ?>
                <li class="page-item"><a class="page-link" onclick="loadeUsers(<?php echo ($i); ?>)"><?php echo ($i); ?></a>
                </li>
            <?php
            }
            ?>

        <?Php
        }
        ?>
        <li class="page-item">
            <a class="page-link" aria-label="Next" <?php if ($userpage < $numofpage) ?> onclick="loadeUsers(<?php echo ($userpage + 1); ?>);" ?>
                Next
            </a>
        </li>

    </ul>
</nav>