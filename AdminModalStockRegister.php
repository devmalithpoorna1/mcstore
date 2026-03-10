<?php

include "connection.php";

$ModalAdShopName = $_POST["ModalAdShopName"];
$ModalAdStockPrame = $_POST["ModalAdStockPrame"];
$ModalAdQuantity = $_POST["ModalAdQuantity"];
$ModalAdPrice = $_POST["ModalAdPrice"];

if ($ModalAdShopName == "0") {
    echo ("Please Select The Shop Name");
} elseif ($ModalAdStockPrame == "0") {
    echo ("Please Select a Product");
} elseif (empty($ModalAdQuantity)) {
    echo ("Please Enter The qty");
} elseif ($ModalAdQuantity < 1 || !is_numeric($ModalAdQuantity)) {
    echo ("Invalid Quentity");
} elseif (empty($ModalAdPrice)) {
    echo ("Please Enter The Price");
} elseif ($ModalAdPrice < 1 || !is_numeric($ModalAdPrice)) {
    echo ("Price cannot be less than 0");
} else {
    $rs =  Database::search("SELECT * FROM `stock` WHERE `seller_stock_id`='$ModalAdShopName' AND `product_id`='$ModalAdStockPrame' AND `price`='$ModalAdPrice'");
    $num = $rs->num_rows;

    if ($num > 0) {
        $row = $rs->fetch_assoc();

        $NewQuantity = $row["qty"] + $ModalAdQuantity;

        Database::iud("UPDATE `stock` SET `qty`='$NewQuantity' WHERE  `id`='" . $row["id"] . "' ");
    } else {
        Database::iud("INSERT INTO `stock` (`product_id`,`price`,`qty`,`seller_stock_id`) VALUES ('$ModalAdStockPrame','$ModalAdPrice','$ModalAdQuantity','$ModalAdShopName')");
    }

    echo ("success");
}
