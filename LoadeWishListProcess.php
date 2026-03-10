<?php
include "connection.php";
session_start();
if (isset($_SESSION["user"])) {
    $userid =  $_SESSION["user"]["id"];
    $useremi =  $_SESSION["user"]["email"];
    $rs2 = Database::search("SELECT * FROM `user` WHERE `id`='$userid' AND `email` = '$useremi'");
    $data2 = $rs2->fetch_assoc();
    $WIshPage = 1;
    if (isset($_GET["WIshPage"]) && $_GET["WIshPage"] > 1) {
        $WIshPage = $_GET["WIshPage"];
    }
    $rs = Database::search("SELECT * FROM `wishlist_details` WHERE `user_id`='$userid'");
    $num = $rs->num_rows;
    $wishsultsperPage = 50;
    $numofpage = ceil($num / $wishsultsperPage);
    $pageresult = ($WIshPage - 1) * $wishsultsperPage;

    $rwrs = Database::search("SELECT * FROM `wishlist_details` WHERE `user_id`='$userid' LIMIT $wishsultsperPage OFFSET $pageresult");
    $rwnum = $rwrs->num_rows;
    for ($x = 0; $x < $rwnum; $x++) {
        $rwdata = $rwrs->fetch_assoc();
?>
        <div class=" homeprocard img-thumbnail border-dark mb-1 text-decoration-none card">
            <div class="col-12 p-1">
                <a href="ProductSingelView.php?products=<?php echo ($rwdata["stock_id"]); ?>">
                    <img src="<?php echo ($rwdata["prodimg"]); ?>" alt="" class="col-12 rounded-3">
                </a>

            </div>
            <div class="col-12 d-flex justify-content-center align-items-center">
                <h2 class="text-start text-primary-emphasis"><?php echo ($rwdata["name"]); ?></h2>
            </div>
            <div class="col-12 d-flex justify-content-center justify-content-lg-between align-items-center rounded-1 mb-1">
                <h5 class="text-start text-dark">RS:<?php echo ($rwdata["price"]); ?></h5>
                <h6 class="text-start d-none d-lg-block text-primary"><?php echo ($rwdata["shop_name"]); ?></h6>
            </div>
            <div class="col-12 d-flex justify-content-between align-items-center mb-1 gap-1">

                <button class="btn btn-danger col-12" onclick="remvewish(<?php echo ($rwdata['stock_id']); ?>, <?php echo ($data2['id']); ?>);"><i class="fa-regular fa-heart"></i></button>

            </div>


        </div>
    <?php
    }
    ?>
    <nav class="mt-3">
        <ul class="pagination justify-content-center" style="cursor: pointer;">


            <li class="page-item ">
                <a class="page-link" aria-label="Previous" <?php if ($WIshPage < $numofpage) ?> onclick="Wishloa(<?php echo ($WIshPage - 1); ?>);" <?php ?>>
                    Priviose
                </a>
            </li>
            <?php

            for ($i = 1; $i <= $numofpage; $i++) {
                if ($i == $WIshPage) {
            ?>


                    <li class="page-item active"><a class="page-link" onclick="Wishloa(<?php echo ($i); ?>)"><?php echo ($i); ?></a>
                    </li>
                <?php
                } else {
                ?>
                    <li class="page-item"><a class="page-link" onclick="Wishloa(<?php echo ($i); ?>)"><?php echo ($i); ?></a></li>
                <?php
                }
                ?>

            <?Php
            }
            ?>


            <li class="page-item">
                <a class="page-link" aria-label="Next" <?php if ($WIshPage < $numofpage) ?> onclick="Wishloa(<?php echo ($WIshPage + 1); ?>);" ?>
                    Next
                </a>
            </li>

        </ul>
    </nav>
<?php
} else {
    header("Location:Signin.php");
}
