

<?php

include "connection.php";

$newpassword = $_POST["newpw"];
$comfermpw = $_POST["comfermpw"];
$verifycode = $_POST["verifycode"];

if (empty($newpassword)) {
    echo ("Please Enter Your New Password");
} else if (strlen($newpassword) <= 8 || strlen($newpassword) > 20) {
    echo ("Your Password should contain 8 to 20 charactors");
} else if (!preg_match("#[0-9]+#", $newpassword)) {
    echo ("Please At Least one digits");
} else if (!preg_match("#[a-z]+#", $newpassword)) {
    echo ("Please At Least lowercase letter");
} else if (!preg_match("#[A-Z]+#", $newpassword)) {
    echo ("Please At Least Uppercase letter");
}else if (!preg_match("#[!@\$\^&\*]+#", $newpassword)) {
    echo ("Please At Least Special Charactors");
}elseif (empty($comfermpw) || $newpassword != $comfermpw) {
    echo ("Please comferm Your Password");
} elseif (empty($verifycode)) {
    echo ("Please Enter Your Verification code");
} else {
  $rs=  Database::search("SELECT * FROM `user` WHERE `veryfication_c`='$verifycode'");
    $num = $rs->num_rows;
    if ($num > 0) {
        $row = $rs->fetch_assoc();
        Database::iud("UPDATE `user` SET `password`='$newpassword', `veryfication_c`= NULL WHERE `id` = '" . $row["id"] . "'");
        echo ("success");
    } else {
        echo ("Verification code is Expire");
    }
}
