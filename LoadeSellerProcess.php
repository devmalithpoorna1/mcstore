<div class="col-12 flex-wrap d-flex justify-content-center align-items-center gap-2">
    <?php
    include "connection.php";
    $sellerpage = 1;
    if (isset($_GET["sellerpage"]) && $_GET["sellerpage"] > 1) {
        $sellerpage = $_GET["sellerpage"];
    }

    $rs = Database::search("SELECT * FROM `seller`");
    $num = $rs->num_rows;
    $sellerresultsperPage = 9;
    $numofpage = ceil($num / $sellerresultsperPage);
    $pageresult = ($sellerpage - 1) * $sellerresultsperPage;

    $rs3 = Database::search("SELECT * FROM `seller`  LIMIT $sellerresultsperPage OFFSET $pageresult");


    $num3 = $rs3->num_rows;
    for ($x = 0; $x < $num3; $x++) {
        $row = $rs3->fetch_assoc();
    ?>
        <div class="usmangecard">
            <div class="col-12 d-flex justify-content-center align-items-center">
                <?php
                $UserProfile = "assets/profile/user.png";
                if (isset($row["shop_img"]) && !empty($row["shop_img"])) {
                    $UserProfile = $row["shop_img"];
                }
                ?>
                <img src="<?php echo ("$UserProfile") ?>" alt="" class="useadm-card-img">
            </div>
            <div class="col-12 d-flex justify-content-center align-items-center mb-4">
                <h5 class="fw-bold"><?php echo ($row["first_name"]) ?><?php echo ($row["last_name"]) ?></h5>
            </div>

            <div class="col-12 d-flex justify-content-center align-items-center mb-4">
                <h5 class="fw-bold"><?php echo ($row["shop_name"]) ?></h5>
            </div>

            <div class="usadmcardsecbody">
                <div class="col-12 d-flex justify-content-center align-items-center">
                    <h5 class="cardtitleh1"><?php echo ($row["first_name"]) ?>&nbsp;<?php echo ($row["last_name"]) ?></h5>
                </div>
                <div class="col-12 d-flex justify-content-center align-items-center">
                    <h5 class="fw-bold text-warning-emphasis"><?php echo ($row["shop_name"])?></h5>
                </div>
                
                <div class="col-12 d-flex justify-content-center align-items-center">
                    <h6 class="cardsectih6"><?php echo ($row["mobile"]) ?></h6>
                </div>
                <div class="col-12 d-flex justify-content-center align-items-center">
                    <h6 class="cardshopeh5 fw-bold text-primary" style="font-size: 0.8em;"><?php echo ($row["email"]) ?></h6>
                </div>
                <div class="col-12 d-flex justify-content-around align-items-center">
                    <h6 class="cardsectih6 text-secondary" style="font-size: 0.8em;"><?php echo ($row["address"]); ?></h6>
                </div>
                <?php
                $proid = $row["provinces_id"];
                $prors = Database::search("SELECT * FROM `provinces` WHERE `id`='$proid'");
                $prdata = $prors->fetch_assoc();
                ?>
                <div class="col-12 d-flex justify-content-around align-items-center">
                    <h6 class="cardsectih6 text-success-emphasis fw-bold" style="font-size: 0.8em;"><?php echo ($prdata["name_en"]); ?></h6>
                </div>
                <?php
                $driid = $row["districts_id"];
                $drirs = Database::search("SELECT * FROM `districts` WHERE `id`='$driid'");
                $dridata = $drirs->fetch_assoc();
                ?>
                <div class="col-12 d-flex justify-content-around align-items-center">
                    <h6 class="cardsectih6 text-success fw-bold" style="font-size: 0.8em;"><?php echo ($dridata["name_en"]); ?></h6>
                </div>
                <div class="col-12 d-flex justify-content-around align-items-center">
                    <?php
                    if ($row["status"] == '1') {
                    ?>
                        <label class="admswitch">
                            <input type="checkbox" class="admcardinput" onclick="ChangeSellerStatus(<?php echo ($row['seller_id']); ?> , 0);">
                            <span class="admslider"></span>
                        </label>
                    <?php
                    } else {
                    ?>
                        <label class="secadmswitch">
                            <input type="checkbox" class="secadmcardinput" onclick="ChangeSellerStatus(<?php echo ($row['seller_id']); ?> , 1);">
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
            <a class="page-link" aria-label="Previous" <?php if ($sellerpage < $numofpage) ?> onclick="loadeSeller(<?php echo ($sellerpage - 1); ?>);" <?php ?>>
                Priviose
            </a>
        </li>
        <?php

        for ($i = 1; $i <= $numofpage; $i++) {
            if ($i == $sellerpage) {
        ?>


                <li class="page-item active"><a class="page-link" onclick="loadeSeller(<?php echo ($i); ?>)"><?php echo ($i); ?></a>
                </li>
            <?php
            } else {
            ?>
                <li class="page-item"><a class="page-link" onclick="loadeSeller(<?php echo ($i); ?>)"><?php echo ($i); ?></a></li>
            <?php
            }
            ?>

        <?Php
        }
        ?>


        <li class="page-item">
            <a class="page-link" aria-label="Next" <?php if ($sellerpage < $numofpage) ?> onclick="loadeSeller(<?php echo ($sellerpage + 1); ?>);" ?>
                Next
            </a>
        </li>

    </ul>
</nav>