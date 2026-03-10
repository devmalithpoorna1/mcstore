<?php

include "connection.php";

$Size = $_POST["ProductSize"];
if (empty($Size)) {
    echo ("Please Enter The Size Name");
} else {
    $rs = Database::search("SELECT * FROM `size` WHERE `size_name` = '$Size'");
    $num = $rs->num_rows;
    if ($num > 0) {
        echo ("The Size Name You Have entered");
    } else {
        Database::iud("INSERT INTO  `size` (`size_name`) VALUE ('$Size')");
        echo ("success");
    }
}
