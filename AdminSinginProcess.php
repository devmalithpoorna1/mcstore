<?php

include "connection.php";
session_start();

$AdEmail = $_POST["AdEmail"];
$AdPassword = $_POST["AdPassword"];

if (empty($AdEmail)) {
  echo ("Please Enter Your Email Address");
} else if (empty($AdPassword)) {
  echo ("Please Enter Your Password");
} else {

  $rs = Database::search("SELECT * FROM `admin` WHERE `email`='$AdEmail' AND `password`='$AdPassword' AND `admin_type_id`='1'");
  $num = $rs->num_rows;

  if ($num > 0) {
    $Admindata = $rs->fetch_assoc();
    if ($Admindata["status"] == 1) {
      $_SESSION["admin"] = $Admindata;
      echo ("success");
    } else {
      echo ("Admin has been blocked");
    }
  } else {
    echo ("Invalid Email Or Password");
  }
}
