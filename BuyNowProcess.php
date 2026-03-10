<?php

include "connection.php";
session_start();
$userId = $_SESSION["user"]["id"];
$errors = [];

if (isset($_POST["payement"]) && isset($_SESSION["user"])) {

    $payement = json_decode($_POST["payement"], true);

    $date = new DateTime();
    $tz = new DateTimeZone("Asia/Colombo");
    $date->setTimezone($tz);

    $time = $date->format("Y-m-d H:i:s");

    Database::iud("INSERT INTO `oder_history`(`order_id`,`order_date`,`amount`, `user_id`) VALUES 
    ('" . $payement["order_id"] . "','$time','" . $payement["amount"] . "','$userId')");

    $ohId = Database::$connection->insert_id;

    $stockRs = Database::search("SELECT * FROM `stock` WHERE `id`='" . $payement["stock_id"] . "'");
    $stock = $stockRs->fetch_assoc();
    $userrs = Database::search("SELECT * FROM `user_address` WHERE `user_id`='$userId'");
    $usernum = $userrs->num_rows;
    $UserAddress = $userrs->fetch_assoc();
    $UserCity = $UserAddress["city"];
    $UserAddr = $UserAddress["address"];
    $UserPcod = $UserAddress["postal_code"];
    $UserProv= $UserAddress["provinces_id"];
    $UserDis = $UserAddress["districts_id"];

    if ($usernum > 0) {
        Database::iud("INSERT INTO `order_address`(`user_id`,`address`,`city`,`posta_lcode`,`oder_history_id`,`districts_id`,`provinces_id`) VALUES ('$userId','$UserAddr','$UserCity','$UserPcod','$ohId','$UserDis','$UserProv')");
    } else {
        echo ("Please Update Your Profile Address");
    }

    if ($stock["qty"] >= $payement["qty"]) {

        Database::iud("INSERT INTO `order_items`(`qty`,`price`,`oder_history_id`,`stock_id`) VALUES ('" . $payement["qty"] . "','" . $stock["price"] . "','$ohId','" . $payement["stock_id"] . "')");

        $newQty = $stock["qty"] - $payement["qty"];
        Database::iud("UPDATE `stock` SET `qty`='$newQty' WHERE `id`='" . $payement["stock_id"] . "'");

    } else {
        $errors[0] = "Insufficient Quantity!";
    }
    
} else {
    $errors[0] = "Invalid Request";
}

$json = [];

if (empty($errors)) {
    $json["status"] = "success";
    $json["ohId"] = $ohId;
} else {
    $json["status"] = "error";
    $json["error"] = $errors[0];
}

echo json_encode($json);
