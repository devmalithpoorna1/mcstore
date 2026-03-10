<?php

include "connection.php";
$id = $_GET["id"];
if (!empty($uid)) {
    echo ("There is no Seller with this name in Reports");
} else {
    $rs = Database::search("SELECT * FROM `reports_details` WHERE `sellerid`='$id'");
    $num = $rs->num_rows;
    if ($num > 0) {
        Database::iud("DELETE FROM `report` WHERE `seller_id`='$id'");
        echo ("success");
    } else {
        echo("This Seller is not in MC STORE");
    }
}
