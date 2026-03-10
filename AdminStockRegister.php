<?php

include "connection.php";

$AdStoShopName = $_POST["AdStoShopName"];
$AdStockPrame = $_POST["AdStockPrame"];
$AdStockQty = $_POST["AdStockQty"];
$AdStoPrice = $_POST["AdStoPrice"];

if ($AdStoShopName == "0") {
    echo ("Please Select The Shop Name");
} elseif ($AdStockPrame == "0") {
    echo ("Please Select a Product");
} elseif (empty($AdStockQty)) {
    echo ("Please Enter The qty");
} elseif ($AdStockQty < 1 || !is_numeric($AdStockQty)) {
    echo ("Invalid Quentity");
} elseif (empty($AdStoPrice)) {
    echo ("Please Enter The Price");
} elseif ($AdStoPrice < 1 || !is_numeric($AdStoPrice)) {
    echo ("Price cannot be less than 0");
} else {
    $rs =  Database::search("SELECT * FROM `stock` WHERE `seller_stock_id`='$AdStoShopName' AND `product_id`='$AdStockPrame' AND `price`='$AdStoPrice'");
    $num = $rs->num_rows;

    if ($num > 0) {
        $row = $rs->fetch_assoc();

        $NewQuantity = $row["qty"] + $AdStockQty;

        Database::iud("UPDATE `stock` SET `qty`='$NewQuantity' WHERE  `id`='" . $row["id"] . "' ");
    } else {
        Database::iud("INSERT INTO `stock` (`product_id`,`price`,`qty`,`seller_stock_id`) VALUES ('$AdStockPrame','$AdStoPrice','$AdStockQty','$AdStoShopName')");
    }

    echo ("success");
}
