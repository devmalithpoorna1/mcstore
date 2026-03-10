<?php

include "connection.php";
$stockid = $_GET["stockid"];
$uid = $_GET["uid"];
if (empty($stockid)) {
    echo ("This product is not in the Wishlist");
} else {
    $rs = Database::search("SELECT * FROM `wishlist` WHERE `user_id`='$uid' AND `stock_id`='$stockid' ");
    $num = $rs->num_rows;
    if ($num > 0) {
        Database::iud("DELETE FROM `wishlist` WHERE `user_id`='$uid' AND `stock_id`='$stockid' ");
        echo ("success");
    } else {
        echo("This product has not been added to the Wishlists.");
    }
}