<?php

include "connection.php";

$AdminNewPw = $_POST["AdminNewPw"];
$AdminCompw = $_POST["AdminCompw"];
$adminverifycode = $_POST["adminverifycode"];

if (empty($AdminNewPw)) {
    echo ("Please Enter Your New Password");
} else if (strlen($AdminNewPw) <= 8 || strlen($AdminNewPw) > 20) {
    echo ("Your Password should contain 8 to 20 charactors");
} else if (!preg_match("#[0-9]+#", $AdminNewPw)) {
    echo ("Please At Least one digits");
} else if (!preg_match("#[a-z]+#", $AdminNewPw)) {
    echo ("Please At Least lowercase letter");
} else if (!preg_match("#[A-Z]+#", $AdminNewPw)) {
    echo ("Please At Least Uppercase letter");
}else if (!preg_match("#[!@\$\^&\*]+#", $AdminNewPw)) {
    echo ("Please At Least Special Charactors");
}elseif (empty($AdminCompw) || $AdminNewPw != $AdminCompw) {
    echo ("Please comferm Your Password");
} elseif (empty($adminverifycode)) {
    echo ("Please Enter Your Verification code");
} else {
  $rs=  Database::search("SELECT * FROM `admin` WHERE `Verification_code`='$adminverifycode'");
    $num = $rs->num_rows;
    if ($num > 0) {
        $row = $rs->fetch_assoc();
        Database::iud("UPDATE `admin` SET `password`='$AdminNewPw', `Verification_code`= NULL WHERE `id` = '" . $row["id"] . "'");
        echo ("success");
    } else {
        echo ("Verification code is Expire");
    }
}