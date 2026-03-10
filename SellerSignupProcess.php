<?php

include "connection.php";

$sefname = $_POST["sefname"];
$selname = $_POST["selname"];
$senumber = $_POST["senumber"];
$seemail = $_POST["seemail"];
$sepassword = $_POST["sepassword"];
$seshopname = $_POST["seshopname"];
$seposcod = $_POST["seposcod"];
$seaddress = $_POST["seaddress"];

if (empty($sefname)) {
    echo ("Please Enter You First Name");
} else if (strlen($sefname) > 20) {
    echo ("Your First Name should be less 20 charactors");
} elseif (empty($selname)) {
    echo ("Please Enter Your Last Name");
} elseif (strlen($selname) > 20) {
    echo ("Your Last Name should be less 20 charactors");
} else if (empty($senumber)) {
    echo ("Please Enter Your Mobile Number");
} else if (strlen($senumber) != 10) {
    echo ("Your Mobile Number Must contain 10 Charactors");
} else if (!preg_match("/07[0,1,2,4,5,6,7,8]{1}[0-9]{7}/", $senumber)) {
    echo ("Invalid Mobile Number");
} else if (empty($seemail)) {
    echo ("Please Enter Your Email Address");
} else if (!filter_var($seemail, FILTER_VALIDATE_EMAIL)) {
    echo ("Invalid Email Address");
} else if (empty($sepassword)) {
    echo ("Please Enter Your Password");
} else if (strlen($sepassword) <= 10 || strlen($sepassword) > 20) {
    echo ("Your Password should contain 10 to 20 charactors");
} else if (!preg_match("#[0-9]+#", $sepassword)) {
    echo ("Please At Least one digits");
} else if (!preg_match("#[a-z]+#", $sepassword)) {
    echo ("Please At Least lowercase letter");
} else if (!preg_match("#[A-Z]+#", $sepassword)) {
    echo ("Please At Least Uppercase letter");
} else if (!preg_match("#[!@\$\^&\*]+#", $sepassword)) {
    echo ("Please At Least Special Charactors");
} elseif (strlen($seshopname) > 25) {
    echo ("Enter Your Shop Name");
} elseif (strlen($seposcod) > 10) {
    echo ("Enter Your Postal Code");
} elseif (strlen($seaddress) > 150) {
    echo ("Enter Your Shop Address");
} else {

    $rs =  Database::search("SELECT * FROM `seller` WHERE `email`='$seemail' AND `mobile`='$senumber'");
    $num = $rs->num_rows;
    $rs2 =  Database::search("SELECT * FROM `seller` WHERE `shop_name`='$seshopname'");
    $num2 = $rs2->num_rows;

    if ($num > 0) {
        echo ("Seller Has been Already Registered with the given email");
    }elseif($num2 > 0){
        echo ("Shop Name Has been Already Registered with the given User Name");
    }else {

        Database::iud("INSERT INTO `seller`(`first_name`,`last_name`,`mobile`,`email`,`password`,`shop_name`,`address`,`Postal_code`,`provinces_id`,`districts_id`) VALUES('$sefname',
        '$selname','$senumber','$seemail','$sepassword','$seshopname','$seaddress','$seposcod','2','11')");
        echo ("success");
     
    }
}