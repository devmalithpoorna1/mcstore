<?php
include "connection.php";
$cartid = $_GET["id"];
$status = $_GET["s"];

$s = ($status == "0") ? "1" : "0";

$result = Database::search("SELECT * FROM `cart` WHERE `cart_id`='$cartid' AND `cart_status`='$status'");
$num = $result->num_rows;
if($num > 0){
    echo("Cart Product Not found");
}else{
    Database::iud("UPDATE `cart` SET `cart_status`='$status' WHERE `cart_id`='$cartid'");
    echo("success");
}
