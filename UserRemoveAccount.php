<?php

include "connection.php";
$uid = $_POST["uid"];
$uemail = $_POST["uemail"];
if (empty($uid)) {
    echo ("There is no User with this name in MC STORE");
} else {
    $rs = Database::search("SELECT * FROM `user` WHERE `id`='$uid' AND `email`='$uemail' ");
    $num = $rs->num_rows;
    if ($num > 0) {
        Database::iud("DELETE FROM `user` WHERE `id`='$uid' AND `email`='$uemail' ");
        echo ("success");
    } else {
        echo("This User is not in MC STORE");
    }
}
