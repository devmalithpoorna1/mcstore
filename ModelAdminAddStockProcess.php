<?php

include "connection.php";

$product = $_POST["product"];
$price = $_POST["price"];
$Quantity = $_POST["Quantity"];
$AddStockShop = $_POST["AddStockShop"];

if ($AddStockShop == "0") {
    echo ("Please Select The Shop Name");
} elseif ($product == "0") {
    echo ("Please Select a Product");
} elseif (empty($Quantity)) {
    echo ("Please Enter The qty");
} elseif ($Quantity < 1 || !is_numeric($Quantity)) {
    echo ("Invalid Quentity");
} elseif (empty($price)) {
    echo ("Please Enter The Price");
} elseif ($price < 1 || !is_numeric($price)) {
    echo ("Price cannot be less than 0");
} else {
    $rs =  Database::search("SELECT * FROM `stock` WHERE `seller_stock_id`='$AddStockShop' AND `product_id`='$product' AND `price`='$price'");
    $num = $rs->num_rows;

    if ($num > 0) {
        $row = $rs->fetch_assoc();

        $NewQuantity = $row["qty"] + $Quantity;

        Database::iud("UPDATE `stock` SET `qty`='$NewQuantity' WHERE  `id`='" . $row["id"] . "' ");
    } else {
        Database::iud("INSERT INTO `stock` (`product_id`,`price`,`qty`,`seller_stock_id`) VALUES ('$product','$price','$Quantity','$AddStockShop')");
    }

    echo ("success");
}
