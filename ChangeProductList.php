<?php
include "connection.php";
$id = $_GET["id"];
$list = $_GET["l"];

$l = ($list == "0") ? "1" : "0";

$rs = Database::search("SELECT * FROM `stock_product_details` WHERE `id`='$id' AND `product_type`='$l'");
$num = $rs->num_rows;
if($num > 0){
    Database::iud("UPDATE `stock_product_details` SET `product_type`='$list' WHERE `id`='$id'");
    echo("success");
}else{
    echo("Product Not found");
}




