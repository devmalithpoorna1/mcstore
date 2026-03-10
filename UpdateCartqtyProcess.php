<?php

include "connection.php";

$cardId = $_GET["id"];
$qty = $_GET["qty"];

if (empty($cardId)) {
    echo "Invalid Requst";
} else if ($qty < 1) {
    echo "Invalid Quantity";
} else {

    $cartRs = Database::search("SELECT * FROM `cart` WHERE `cart_id`='$cardId' ");
    $cartNum = $cartRs->num_rows;

    if ($cartNum > 0) {

        $cartRow = $cartRs->fetch_assoc();
        $stockId = $cartRow["stock_id"];


        $stockRs = Database::search("SELECT * FROM `stock_product_details` WHERE `stock_id`='$stockId' ");
        $stock = $stockRs->fetch_assoc();

        if ($stock["qty"] >= $qty) {

            // cart update
            Database::iud("UPDATE `cart` SET qty='$qty' WHERE `cart_id`='$cardId'");
            echo "success";

        } else {
            echo "Quantity Exceeded.!";
        }

    } else {
        echo "Cart item not found!";
    }

}
