<?php

include "connection.php";

$selnewpassword = $_POST["selnewpw"];
$selcomfermpw = $_POST["selcomfermpw"];
$selverifycode = $_POST["selverifycode"];

if (empty($selnewpassword)) {
    echo ("Please Enter Your New Password");
} else if (strlen($selnewpassword) <= 8 || strlen($selnewpassword) > 20) {
    echo ("Your Password should contain 8 to 20 charactors");
} else if (!preg_match("#[0-9]+#", $selnewpassword)) {
    echo ("Please At Least one digits");
} else if (!preg_match("#[a-z]+#", $selnewpassword)) {
    echo ("Please At Least lowercase letter");
} else if (!preg_match("#[A-Z]+#", $selnewpassword)) {
    echo ("Please At Least Uppercase letter");
}else if (!preg_match("#[!@\$\^&\*]+#", $selnewpassword)) {
    echo ("Please At Least Special Charactors");
}elseif (empty($selcomfermpw) || $selnewpassword != $selcomfermpw) {
    echo ("Please comferm Your Password");
} elseif (empty($selverifycode)) {
    echo ("Please Enter Your Verification code");
} else {
  $rs=  Database::search("SELECT * FROM `seller` WHERE `Verification_code`='$selverifycode'");
    $num = $rs->num_rows;
    if ($num > 0) {
        $row = $rs->fetch_assoc();
        Database::iud("UPDATE `seller` SET `password`='$selnewpassword', `Verification_code`= NULL WHERE `seller_id` = '" . $row["seller_id"] . "'");
        echo ("success");
    } else {
        echo ("Verification code is Expire");
    }
}