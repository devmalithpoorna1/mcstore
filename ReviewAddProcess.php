<?php

include "connection.php";

$uid = $_POST["uid"];
$ucomm = $_POST["ucomm"];
$stid = $_POST["stid"];

if(empty($uid)){
    echo("Please Login First");
}else if (empty($ucomm)){
    echo("Please Enter the review");
}else if (empty($stid)){
    echo("Please Select the Products");
}else{
    Database::iud("INSERT INTO `feedback`(`user_id`,`stock_id`,`comment`) VALUES('$uid',
    '$stid','$ucomm')");
    echo ("success");
}