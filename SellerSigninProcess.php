<?php

include "connection.php";
session_start();

$seloemail = $_POST["seloemail"];
$selopass = $_POST["selopass"];

if (empty($seloemail)) {
    echo ("Please Enter Your Email Address");
} else if (empty($selopass)) {
    echo ("Please Enter Your Password");
} else {

    $rs = Database::search("SELECT * FROM `seller` WHERE `email`='$seloemail' AND `password`='$selopass'");
    $num = $rs->num_rows;

    if ($num > 0) {

        $sellerdata = $rs->fetch_assoc();

        if ($sellerdata["status"] == 1) {

            $_SESSION["seller"] = $sellerdata;

            if ($_POST["seloremb"] == "true") {
                setcookie("seloemail", $seloemail, time() + 60 * 60 * 24 * 7);
                setcookie("selopass", $selopass, time() + 60 * 60 * 24 * 7);
            } else {
                setcookie("seloemail", "", -1);
                setcookie("selopass", "", -1);
            }
            echo("success");
        } else {
            echo ("Seller has been blocked");
        }
    } else {
        echo ("Invalid Email Or Password");
    }
}