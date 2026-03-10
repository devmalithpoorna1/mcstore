<?php

include "connection.php";

$Category = $_POST["Category"];
if(empty($Category)){
echo("Please Enter The Cayegory Name");
} else if (empty($_FILES["ProdCatImage"])) {
    echo ("Plase Select The Category img");
}else{
    $rs = Database::search("SELECT * FROM `category` WHERE `cat_name` = '$Category'");
    $num = $rs->num_rows;
    if($num > 0){
        echo("The Categor Name You Have entered");
    }else{
        $imgPath = "assets/categoryimg/" . $_FILES["ProdCatImage"]["name"];
        move_uploaded_file($_FILES["ProdCatImage"]["tmp_name"], $imgPath);
        Database::iud("INSERT INTO  `category` (`cat_name`,`cat_img`) VALUE ('$Category','$imgPath')");
        echo("success");
    }
}