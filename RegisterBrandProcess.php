<?php

include "connection.php";

$Brand = $_POST["ProductBrand"];
if (empty($Brand)) {
    echo ("Please Enter The Brand Name");
} else {
    $rs = Database::search("SELECT * FROM `brand` WHERE `brand_name` = '$Brand'");
    $num = $rs->num_rows;
    if ($num > 0) {
        echo ("The Categor Name You Have entered");
    } else {
        Database::iud("INSERT INTO  `brand` (`brand_name`) VALUE ('$Brand')");
        echo ("success");
    }
}
