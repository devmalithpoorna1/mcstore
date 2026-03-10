<div class="col-12 d-flex justify-content-center align-items-center flex-wrap gap-2">

    <?php
    include "connection.php";
    $productpage = 1;
    if (isset($_GET["productpage"]) && $_GET["productpage"] > 1) {
        $productpage = $_GET["productpage"];
    }

    $rs = Database::search("SELECT * FROM `product_details`");
    $num = $rs->num_rows;
    $ProductresultsperPage = 20;
    $numofpage = ceil($num / $ProductresultsperPage);
    $pageresult = ($productpage - 1) * $ProductresultsperPage;

    $rs3 = Database::search("SELECT * FROM `product_details`WHERE `product_type`='1'  LIMIT $ProductresultsperPage OFFSET $pageresult");


    $num3 = $rs3->num_rows;
    for ($x = 0; $x < $num3; $x++) {
        $row = $rs3->fetch_assoc();
    ?>
        <div class="mangecard">
            <div class="col-12 d-flex justify-content-center align-items-center">
                <?php

                if ($row["prdocut_status"] == '1') {
                ?>
                    <h6 class="text-success fw-bold"> Active</h6>
                <?php
                } else {
                ?>
                    <h6 class="text-danger fw-bold"> Innactive</h6>
                <?php

                }

                ?>

            </div>
            <div class="col-12 d-flex justify-content-center align-items-center">
                <img src="<?php echo ($row["prodimg"]) ?>" alt="" class="adm-card-img">
            </div>
            <div class="col-12 d-flex justify-content-center align-items-center">
                <h5 class="fw-bold"><?php echo ($row["name"]) ?></h5>
            </div>
            <div class="col-12 d-flex justify-content-center align-items-center">
                <h6 class="text-primary"><?php echo ($row["shop_name"]) ?></h6>
            </div>
            <div class="admcardsecbody">
                <div class="col-12 d-flex justify-content-center align-items-center">
                    <h3 class="cardtitleh1 text-primary fw-bold"><?php echo ($row["name"]) ?></h3>
                </div>
                <div class="col-12 d-flex justify-content-center align-items-center">
                    <h5 class="cardshopeh5 text-primary-emphasis"><?php echo ($row["shop_name"]) ?></h5>
                </div>
                <div class="col-12 d-flex justify-content-center align-items-center">
                    <h6 class="cardsectih6"><?php echo ($row["cat_name"]) ?>&nbsp;|</h6>
                    <h6 class="cardsectih6">&nbsp;<?php echo ($row["brand_name"]) ?></h6>
                </div>
                <div class="col-12 d-flex justify-content-center align-items-center">
                    <h6 class="cardsectih6"><?php echo ($row["color_name"]) ?>&nbsp;|</h6>
                    <h6 class="cardsectih6">&nbsp;<?php echo ($row["ver_name"]) ?></h6>
                </div>
                <div class="col-12 d-flex justify-content-center align-items-center">
                    <h6 class="cardsectih6"><?php echo ($row["size_name"]) ?></h6>
                </div>
                <div class="col-12 d-flex justify-content-around align-items-center">
                    <?php

                    if ($row["admin_status"] == '1') {
                    ?>
                        <label class="admswitch">
                            <input type="checkbox" class="admcardinput"  onclick="ChangeProductAction(<?php echo ($row['id']); ?> ,0);">
                            <span class="admslider"></span>
                        </label>
                    <?php
                    } else {
                    ?>
                        <label class="secadmswitch">
                            <input type="checkbox" class="secadmcardinput" onclick="ChangeProductAction(<?php echo ($row['id']); ?> ,1);">
                            <span class="secadmslider"></span>
                        </label>
                    <?php

                    }

                    ?>

                    <button class="admbtn" onclick="AdmLoadeUpdateProducts(<?php echo ($row['id']); ?> );">Edit</button>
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
            <a class="page-link" aria-label="Previous" <?php if ($productpage < $numofpage) ?> onclick="loadeProduct(<?php echo ($productpage - 1); ?>);" <?php ?>>
                Priviose
            </a>
        </li>
        <?php

        for ($i = 1; $i <= $numofpage; $i++) {
            if ($i == $productpage) {
        ?>


                <li class="page-item active"><a class="page-link" onclick="loadeProduct(<?php echo ($i); ?>)"><?php echo ($i); ?></a>
                </li>
            <?php
            } else {
            ?>
                <li class="page-item"><a class="page-link" onclick="loadeProduct(<?php echo ($i); ?>)"><?php echo ($i); ?></a></li>
            <?php
            }
            ?>
        <?Php

        }
        ?>


        <li class="page-item">
            <a class="page-link" aria-label="Next" <?php if ($productpage < $numofpage) ?> onclick="loadeProduct(<?php echo ($productpage + 1); ?>);" ?>
                Next
            </a>
        </li>

    </ul>
</nav>