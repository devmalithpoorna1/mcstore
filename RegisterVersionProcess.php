<?php

include "connection.php";

$version = $_POST["ProductVersion"];
if (empty($version)) {
    echo ("Please Enter The Color Name");
} else {
    $rs = Database::search("SELECT * FROM `version` WHERE `ver_name` = '$version'");
    $num = $rs->num_rows;
    if ($num > 0) {
        echo ("The Vesion Have entered");
    } else {
        Database::iud("INSERT INTO  `version` (`ver_name`) VALUE ('$version')");
        echo ("success");
    }
}
