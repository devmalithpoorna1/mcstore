<?php
include "connection.php";
$id = $_GET["id"];
$status = $_GET["s"];

$s = ($status == "0") ? "1" : "0";

$rs = Database::search("SELECT * FROM `product` WHERE `id`='$id' AND `prdocut_status`='$s'");
$num = $rs->num_rows;
if($num > 0){
    Database::iud("UPDATE `product` SET `prdocut_status`='$status' WHERE `id`='$id'");
    echo("success");
}else{
    echo("Product Not found");
}




