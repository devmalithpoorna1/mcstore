<?php

include "connection.php";
session_start();
$uid = $_GET["uid"];
$stockId = $_GET["stockid"];
$sinselid = $_POST["sinselid"];

if (empty($stockId)) {
    echo "Invalid Stock";
} else {
    Database::iud("INSERT INTO `wishlist`(`user_id`,`stock_id`) VALUES('$uid','$stockId')");
    echo ("success");
}
