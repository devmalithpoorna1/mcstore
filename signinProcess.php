<?php

include "connection.php";
session_start();

$email = $_POST["Email"];
$password = $_POST["Password"];

if (empty($email)) {
    echo ("Please Enter Your Email Address");
} else if (empty($password)) {
    echo ("Please Enter Your Password");
} else {

    $rs = Database::search("SELECT * FROM `user` WHERE `email`='$email' AND `password`='$password'");
    $num = $rs->num_rows;

    if ($num > 0) {

        $row = $rs->fetch_assoc();

        if ($row["status"] == 1) {

            $_SESSION["user"] = $row;

            if ($_POST["Remember"] == "true") {
                setcookie("Email", $email, time() + 60 * 60 * 24 * 7);
                setcookie("Password", $password, time() + 60 * 60 * 24 * 7);
            } else {
                setcookie("Email", "", -1);
                setcookie("Password", "", -1);
            }
            echo("success");
        } else {
            echo ("User has been blocked");
        }
    } else {
        echo ("Invalid Email Or Password");
    }
}
