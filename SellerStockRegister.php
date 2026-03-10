<?php

include "connection.php";

$id = $_GET["id"];

$SellStProName = $_POST["SellStProName"];
$SellStPrice = $_POST["SellStPrice"];
$SellStQty = $_POST["SellStQty"];
$SelDashShopName = $_POST["SelDashShopName"];
if ($SellStProName == "0") {
    echo ("Please Select a Product");
} elseif (empty($SellStQty)) {
    echo ("Please Enter The Quantity");
} elseif ($SellStQty < 1 || !is_numeric($SellStQty)) {
    echo ("Invalid Quentity");
} elseif (empty($SellStPrice)) {
    echo ("Please Enter The Price");
} elseif ($SellStPrice < 1 || !is_numeric($SellStPrice)) {
    echo ("Price cannot be less than 0");
} else {
    $rs =  Database::search("SELECT * FROM `stock` WHERE `seller_stock_id`='$id' AND `product_id`='$SellStProName' AND `price`='$SellStPrice'");
    $num = $rs->num_rows;

    if ($num > 0) {
        $row = $rs->fetch_assoc();

        $SellNewQuantity = $row["qty"] + $SellStQty;

        Database::iud("UPDATE `stock` SET `qty`='$SellNewQuantity' WHERE  `id`='" . $row["id"] . "' ");
    } else {
        Database::iud("INSERT INTO `stock` (`product_id`,`price`,`qty`,`seller_stock_id`) VALUES ('$SellStProName','$SellStPrice','$SellStQty','$id')");
    }

    echo ("success");
}
