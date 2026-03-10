<?php

include "connection.php";
session_start();

$user = $_SESSION["user"];
$userId = $user["id"];
$userEmi = $user["email"];
$error = '';

$stockList = [];
$qtyList = [];


if (isset($_POST["cart"]) && $_POST["cart"] == "true") {

    $rs = Database::search("SELECT * FROM `cart` WHERE `user_id`='$userId' AND `cart_status`='1'");
    $num = $rs->num_rows;

    for ($i = 0; $i < $num; $i++) {
        $row = $rs->fetch_assoc();

        $stockList[] = $row["stock_id"];
        $qtyList[] = $row["qty"];
    }
} else {

    $stockList[] = $_POST["stockid"];
    $qtyList[] = $_POST["qty"];
}


$merchantId = "1227757";
$merchantSecret = "MzY4OTY0NTUzMzM4NjQ5NTE0OTY2MDQzNzc1ODkzMDg2NDA5MTA=";
$items = [];
$netTotal = 0;
$currency = "LKR";
$orderId = uniqid();

for ($x = 0; $x < sizeof($stockList); $x++) {

    $stockRs = Database::search("SELECT * FROM `stock_product_details` WHERE `stock_id`='" . $stockList[$x] . "' ");
    $stock = $stockRs->fetch_assoc();

    $stockQty = $stock["qty"];

    if ($stockQty >= $qtyList[$x]) {

        $items[] = $stock["name"];
        $netTotal += intval($stock["price"]) * intval($qtyList[$x]);
    } else {
        $error = "Insufficient Quantity";
    }
}
$uaddresrs = Database::search("SELECT * FROM `user_address` WHERE `user_id`='$userId'");
$adnum = $uaddresrs->num_rows;
$adrow = $uaddresrs->fetch_assoc();
// Delivery Fee
$usdelers = Database::search("SELECT * FROM `delevery` WHERE `provinces_id`='" . $adrow["provinces_id"] . "'");
$usdelnum = $usdelers->num_rows;
$usdedata = $usdelers->fetch_assoc();
$userdelelveryfee = $usdedata["del_fee"];

$netTotal += $userdelelveryfee;

$hash = strtoupper(
    md5(
        $merchantId .
            $orderId .
            number_format($netTotal, 2, '.', '') .
            $currency .
            strtoupper(md5($merchantSecret))
    )
);

$payement = [];
$payement["sandbox"] = true;
$payement["merchant_id"] = $merchantId;
$payement["return_url"] = "http://localhost/mc_store";
$payement["cancel_url"] = "http://localhost/mc_store";
$payement["notify_url"] = "http://localhost/mc_store/notify";
$payement["order_id"] = $orderId;
$payement["items"] = implode(" , ", $items);
$payement["amount"] = number_format($netTotal, 2, '.', '');
$payement["currency"] = $currency;
$payement["hash"] = $hash;
$payement["first_name"] = $user["first_name"];
$payement["last_name"] = $user["last_name"];
$payement["email"] = $user["email"];
$payement["phone"] = $user["mobile"];


$addressRs = Database::search("SELECT * FROM `user_address` WHERE `user_id`='$userId'");
$num = $addressRs->num_rows;


if ($num > 0) {
    $address = $addressRs->fetch_assoc();
    $payement["address"] = $address["address"];
    $payement["city"] = $address["city"];
    $payement["country"] = "Sri Lanka";
} else {
    $error = "Please update your address to checkout";
}




$json = [];
if (empty($error)) {

    $json["status"] = "success";
    $json["payement"] = $payement;
} else {

    $json["status"] = "error";
    $json["error"] = $error;
}

echo json_encode($json);
