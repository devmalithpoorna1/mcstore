<?php

include "connection.php";
session_start();
$uid = $_GET["uid"];
$stockId = $_GET["stockid"];
$qty = $_GET["qty"];
$sinselid = $_POST["sinselid"];

if (empty($stockId)) {
    echo "Invalid Stock";
} else if (empty($qty)) {
    echo "Please enter the quantity you want";
} else if ($qty < 1) {
    echo "Quantity cannot be less than 1";
} else {

    $srs = Database::search("SELECT * FROM `stock` WHERE `id`='$stockId'");
    $sRow = $srs->fetch_assoc();

    $rs = Database::search("SELECT * FROM `cart` WHERE user_id = '$uid' AND stock_id='$stockId' ");
    $num = $rs->num_rows;

    if ($num > 0) {

        $row = $rs->fetch_assoc();
        $cartId = $row["cart_id"];

        $newQty = $row["qty"] + $qty;
        if ($sRow["qty"] >= $newQty) {
            Database::iud("UPDATE `cart` SET `qty`='$newQty' WHERE `cart_id`='$cartId' ");
            echo "Cart quantity updated.!";
        } else {
            echo "Quantity exceeded.!";
        }
    } else {
        if ($sRow["qty"] >= $qty) {
            Database::iud("INSERT INTO `cart`(`user_id`,`stock_id`,`qty`,`cart_seller_id`) VALUES ('$uid','$stockId','$qty','$sinselid')");
            echo "success";
         
        } else {
            echo "Quantity exceeded.!";
           
        }
    }
}
