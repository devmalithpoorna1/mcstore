<?php

include "connection.php";
$sid = $_POST["sid"];
$uid = $_GET["uid"];
if (empty($sid)) {
    echo ("Not Found In This Seller");
} else {
    $rs = Database::search("SELECT * FROM `follow` WHERE `user_id` = '$uid' AND `follow_seller_id`='$sid'");
    $num = $rs->num_rows;
    if ($num > 0) {
        echo ("The Seller Is Follow");
    } else {
        Database::iud("INSERT INTO  `follow` (`user_id`,`follow_seller_id`) VALUE ('$uid','$sid')");
        echo ("success");
    }
}
