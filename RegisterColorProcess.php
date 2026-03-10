<?php

include "connection.php";

$Color = $_POST["ProductColor"];
if (empty($Color)) {
    echo ("Please Enter The Color Name");
} else {
    $rs = Database::search("SELECT * FROM `color` WHERE `color_name` = '$Color'");
    $num = $rs->num_rows;
    if ($num > 0) {
        echo ("The Color Name You Have entered");
    } else {
        Database::iud("INSERT INTO  `color` (`color_name`) VALUE ('$Color')");
        echo ("success");
    }
}
