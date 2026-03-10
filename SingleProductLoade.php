

<?php
include "connection.php";
$SingleProduct = 1;
if (isset($_GET["SingleProduct"]) && $_GET["SingleProduct"] > 1) {
    $SingleProduct = $_GET["SingleProduct"];
}

$rs = Database::search("SELECT * FROM `stock_product_details`");
$num = $rs->num_rows;
$SinPro = 25;
$numofpage = ceil($num / $SinPro);
$pageresult = ($SingleProduct - 1) * $SinPro;

$rs = Database::search("SELECT * FROM  `stock_product_details` WHERE `admin_status`='1' AND `prdocut_status`='1' AND `product_type`='1' AND `status`='1' ORDER BY `stock_product_details`.`stock_id` LIMIT $SinPro OFFSET $pageresult");

$num = $rs->num_rows;
for ($x = 0; $x < $num; $x++) {
    $row = $rs->fetch_assoc();
?>
    <a href="ProductSingelView.php?products=<?php echo $row["stock_id"]; ?>" class="card homeprocard img-thumbnail border-dark mb-1 text-decoration-none">
        <div class="card-body">
            <div class="col-12 p-1">
                <img src="<?php echo $row["prodimg"]; ?>" alt="" class="col-12 rounded-3">
            </div>
            <div class="col-12 d-flex justify-content-center align-items-center">
                <h5 class="text-start text-primary-emphasis"><?php echo $row["name"] ?></h5>
            </div>
            <div class="col-12 d-flex justify-content-start align-items-center rounded-1">
                <h5 class="text-start text-dark">RS:<?php echo $row["price"] ?></h5>
            </div>
        </div>
    </a>

<?php
}
?>
<?php
if ($num > 0) {

?>
    <div class="col-12 d-flex justify-content-center align-items-center">
        <div class="col-10 d-flex justify-content-end align-items-center">

            <nav aria-label="Page navigation example">
                <ul class="pagination">
                    <li class="page-item">
                        <a class="page-link" aria-label="Previous" <?php if ($SingleProduct < $numofpage) { ?> onclick="SingleProduct(<?php echo($SingleProduct - 1);} ?>);" ?>
                            <span aria-hidden="true">&laquo;</span>
                        </a>
                    </li>

                    <?php

                    for ($x = 1; $x <= $numofpage; $x++) {
                        if ($x == $SingleProduct) {
                    ?>
                            <li class="page-item active">
                                <span class="page-link" onclick="SingleProduct(<?php echo ($x); ?>)"><?php echo ($x); ?></span>
                            </li>
                        <?php
                        } else {
                        ?>
                            <li class="page-item">
                                <span class="page-link" onclick="SingleProduct(<?php echo ($x); ?>)"> <?php echo ($x); ?></span>
                            </li>
                    <?php
                        }
                    }
                    ?>
                    <li class="page-item">
                        <a class="page-link" aria-label="Next" <?php if ($SingleProduct < $numofpage) { ?> onclick="SingleProduct(<?php echo ($SingleProduct + 1); } ?>);" ?>
                            <span aria-hidden="true">&raquo;</span>
                        </a>
                    </li>
                </ul>
            </nav>

        </div>
    </div>

<?php


}

?>
