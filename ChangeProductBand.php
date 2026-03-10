<?php
include "connection.php";
$id = $_GET["id"];
$band = $_GET["b"];

$b = ($band == "0") ? "1" : "0";

$rs = Database::search("SELECT * FROM `product` WHERE `id`='$id' AND `admin_status`='$b'");
$num = $rs->num_rows;
if($num > 0){
    Database::iud("UPDATE `product` SET `admin_status`='$band' WHERE `id`='$id'");
    echo("success");
}else{
    echo("Product Not found");
}




