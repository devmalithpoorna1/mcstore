<?php

include "connection.php";
$sid = $_POST["sid"];
$uid = $_GET["uid"];
if (empty($sid)) {
    echo ("There is no seller with this name in MC STORE");
} else {
    $rs = Database::search("SELECT * FROM `follow` WHERE `user_id`='$uid' AND `follow_seller_id`='$sid' ");
    $num = $rs->num_rows;
    if ($num > 0) {
        Database::iud("DELETE FROM `follow` WHERE `user_id`='$uid' AND `follow_seller_id`='$sid' ");
        echo ("success");
    } else {
        echo("This seller is not in your following list");
    }
}
