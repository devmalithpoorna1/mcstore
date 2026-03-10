<?php
include "connection.php";
$pwid = $_POST["pwid"];
$pwname = $_POST["pwname"];

if (empty($pwid)) {
    echo ("Plase Refresh Page Or Re Signin from Admin Dashboard");
} else if (empty($pwname)) {
    echo ("Plase Enter Delevery Fee");
} else {
    $rs =  Database::search("SELECT * FROM `delevery` WHERE `provinces_id`='$pwid'");
    $num = $rs->num_rows;
    if ($num > 0) {
        Database::iud("UPDATE `delevery` SET `del_fee`='$pwname' WHERE provinces_id='$pwid' ");
        echo "success";
       
    } else {
        echo ("There is no province matching this id.");
    }
}
