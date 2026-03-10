<?php

include "connection.php";
session_start();
if (isset($_SESSION["user"])) {
   
    $userid = $_SESSION["user"]["id"];

    if (empty($_FILES["userimg"])) {
        echo ("Please Select Profile Image");
    }else{
        $rs = Database::search("SELECT * FROM `user` WHERE `id`='$userid'");
        if ($rs->num_rows > 0) {
    
    
            $ud = $rs->fetch_assoc();
    
            if (isset($ud["userimg"]) && !empty($ud["userimg"])) {
                unlink($ud["userimg"]);
            }
            $imgpath = "assets/profile/" . uniqid() . $_FILES["userimg"]["name"];
            move_uploaded_file($_FILES["userimg"]["tmp_name"], $imgpath);
            Database::iud("UPDATE `user` SET `userimg`='$imgpath' WHERE `id`='$userid' ");
            echo ("success");
        } else {
            echo ("User Not Found");
        }
    }
} else {
    header("Location:signin.php");
}
