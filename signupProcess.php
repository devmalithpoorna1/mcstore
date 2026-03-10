<?php

include "connection.php";

$fname = $_POST["firstname"];
$lname = $_POST["lastname"];
$mobile = $_POST["mobile"];
$email = $_POST["email"];
$password = $_POST["password"];

if (empty($fname)) {
    echo ("Please Enter You First Name");
} else if (strlen($fname) > 20) {
    echo ("Your First Name should be less 20 charactors");
} elseif (empty($lname)) {
    echo ("Please Enter Your Last Name");
} elseif (strlen($lname) > 20) {
    echo ("Your Last Name should be less 20 charactors");
} else if (empty($mobile)) {
    echo ("Please Enter Your Mobile Number");
} else if (strlen($mobile) != 10) {
    echo ("Your Mobile Number Must contain 10 Charactors");
} else if (!preg_match("/07[0,1,2,4,5,6,7,8]{1}[0-9]{7}/", $mobile)) {
    echo ("Invalid Mobile Number");
} else if (empty($email)) {
    echo ("Please Enter Your Email Address");
} else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo ("Invalid Email Address");
} else if (empty($password)) {
    echo ("Please Enter Your Password");
} else if (strlen($password) <= 8 || strlen($password) > 20) {
    echo ("Your Password should contain 8 to 20 charactors");
} else if (!preg_match("#[0-9]+#", $password)) {
    echo ("Please At Least one digits");
} else if (!preg_match("#[a-z]+#", $password)) {
    echo ("Please At Least lowercase letter");
} else if (!preg_match("#[A-Z]+#", $password)) {
    echo ("Please At Least Uppercase letter");
}else if (!preg_match("#[!@\$\^&\*]+#", $password)) {
    echo ("Please At Least Special Charactors");
}else {

    $rs =  Database::search("SELECT * FROM `user` WHERE `email`='$email'");
    $num = $rs->num_rows;

    if ($num > 0) {
        echo ("User Has been Already Registered with the given email");
    } else {

        Database::iud("INSERT INTO `user`(`first_name`,`last_name`,`mobile`,`email`,`password`,`user_type_id`) VALUES('$fname',
        '$lname','$mobile','$email','$password','1')");
        echo ("success");
    }
}
