<?php

include "connection.php";

$id = $_POST["id"];
$shopname = $_POST["shopname"];
$Name = $_POST["Name"];
$Description = $_POST["Description"];
$category = $_POST["category"];
$brand = $_POST["brand"];
$color = $_POST["color"];
$size = $_POST["size"];


$UpdateProdVersiion = $_POST["UpdateProdVersiion"];
$UpProMeterial = $_POST["UpProMeterial"];
$UpProVersion = $_POST["UpProVersion"];
$UpProCapability = $_POST["UpProCapability"];
$UpSubDesc = $_POST["UpSubDesc"];

if (empty($Name)) {
    echo ("Plase Enter The Product Name");
} else if (empty($Description)) {
    echo ("Plase Enter The Product description");
} else {
    $rs =  Database::search("SELECT * FROM `product` WHERE `id` !='$id' AND (`name`='$Name' AND`color_id`='$color' AND `brand_id`='$brand' AND `category_id`='$category' AND `size_id`='$size' AND `version_id`='$UpdateProdVersiion' AND `seller_id`='$shopname'AND `subdes`='$UpSubDesc'AND `meterial`='$UpProMeterial'AND `version`='$UpProVersion'AND `capability`='$UpProCapability')");
    $num = $rs->num_rows;

    if ($num > 0) {
        echo ("the product you are going to update is already in the list");
    } else {
        $rs2 = Database::search("SELECT * FROM `product` WHERE `id`='$id'");
        $data = $rs2->fetch_assoc();

        $imgPath = $data["prodimg"];
        $imgPath1 = $data["subimg1"];
        $imgPath2 = $data["subimg2"];
        $imgPath3 = $data["subimg3"];
        $imgPath4 = $data["subimg4"];
        if (!empty($_FILES["UpdateProdImage"])) {
            unlink($data["prodimg"]);
            $imgPath = "assets/productimg/" . $_FILES["UpdateProdImage"]["name"];
            move_uploaded_file($_FILES["UpdateProdImage"]["tmp_name"], $imgPath);
        } if ( !empty($_FILES["UpsubTagimg1"])) {
            $imgPath1 = "assets/desdcripimg/image1/" . uniqid() . $_FILES["UpsubTagimg1"]["name"];
            move_uploaded_file($_FILES["UpsubTagimg1"]["tmp_name"], $imgPath1);
        } if (!empty($_FILES["UpsubTagimg2"])) {
            $imgPath2 = "assets/desdcripimg/image2/" . uniqid() . $_FILES["UpsubTagimg2"]["name"];
            move_uploaded_file($_FILES["UpsubTagimg2"]["tmp_name"], $imgPath2);
        } if (!empty($_FILES["UpsubTagimg3"])) {
            $imgPath3 = "assets/desdcripimg/image3/" . uniqid() . $_FILES["UpsubTagimg3"]["name"];
            move_uploaded_file($_FILES["UpsubTagimg3"]["tmp_name"], $imgPath3);
        } if (!empty($_FILES["UpsubTagimg4"])) {
            $imgPath4 = "assets/desdcripimg/image4/" . uniqid() . $_FILES["UpsubTagimg4"]["name"];
            move_uploaded_file($_FILES["UpsubTagimg4"]["tmp_name"], $imgPath4);
        }



        Database::iud("UPDATE `product` SET `seller_id`='$shopname', `name`='$Name',`discription`='$Description',`prodimg`='$imgPath',`brand_id`='$brand',`color_id`='$color',`size_id`='$size',`category_id`='$category',`version_id`='$UpdateProdVersiion',`subdes`='$UpSubDesc',`meterial`='$UpProMeterial',`version`='$UpProVersion',`capability`='$UpProCapability',`subimg1`='$imgPath1',`subimg2`='$imgPath2',`subimg3`='$imgPath3',`subimg4`='$imgPath4' WHERE `id`='$id'");
        echo ("success");
    }
}
