<?php

include "connection.php";
session_start();
if (isset($_SESSION["seller"])) {
   
    $sellerid = $_SESSION["seller"]["seller_id"];

    if (empty($_FILES["shop_img"])) {
        echo ("Please Select Profile Image");
    }else{
        $rs = Database::search("SELECT * FROM `seller` WHERE `seller_id`='$sellerid'");
        if ($rs->num_rows > 0) {
    
    
            $sd = $rs->fetch_assoc();
    
            if (isset($sd["shop_img"]) && !empty($sd["shop_img"])) {
                unlink($sd["shop_img"]);
            }
            $imgpath = "assets/profile/" . uniqid() . $_FILES["shop_img"]["name"];
            move_uploaded_file($_FILES["shop_img"]["tmp_name"], $imgpath);
            Database::iud("UPDATE `seller` SET `shop_img`='$imgpath' WHERE `seller_id`='$sellerid' ");
            echo ("success");
        } else {
            echo ("User Not Found");
        }
    }
} else {
    header("Location:signin.php");
}
