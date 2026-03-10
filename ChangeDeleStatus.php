<?php
include "connection.php";
$id = $_GET["id"];
$status = $_GET["s"];

$s = ($status == "0") ? "1" : "0";

$rs = Database::search("SELECT * FROM `order_items` WHERE `id`='$id' AND `dele_status`='$s'");
$num = $rs->num_rows;
if($num > 0){
    Database::iud("UPDATE `order_items` SET `dele_status`='$status' WHERE `id`='$id'");
    echo("success");
}else{
    echo("Product Not found");
}



