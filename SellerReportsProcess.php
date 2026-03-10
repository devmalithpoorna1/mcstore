<?php

include "connection.php";
$uid = $_GET["uid"];
$selid = $_GET["selid"];
$message = $_POST["message"];

if(empty($message)){
    echo("Please Enter The Reason");
}elseif(empty($_FILES["image"])){
        echo("Please Uploade Reports Image");
}else{
    $imgPath = "assets/reports/" . $_FILES["image"]["name"];
    move_uploaded_file($_FILES["image"]["tmp_name"], $imgPath);
    Database::iud("INSERT INTO `report`(`user_id`,`seller_id`,`reason`,`re_img`) VALUES ('$uid','$selid','$message','$imgPath')");
    echo("success");

    $selreprs = Database::search("SELECT * FROM `report` WHERE `seller_id`='$selid'");
    $selrenum = $selreprs->num_rows;
    if($selrenum > 2){
        Database::iud("UPDATE `seller` SET `status`='0' WHERE `seller_id`='$selid'");
        echo ("Report");
    }
}