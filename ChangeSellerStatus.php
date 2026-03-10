<?php
include "connection.php";
$id = $_GET["id"];
$status = $_GET["s"];

$s = ($status == "0") ? "1" : "0";

$rs = Database::search("SELECT * FROM `seller` WHERE `seller_id`='$id' AND `status`='$s'");
$num = $rs->num_rows;
if($num > 0){
    Database::iud("UPDATE `seller` SET `status`='$status' WHERE `seller_id`='$id'");
    echo("success");
}else{
    echo("Seller Not found");
}


