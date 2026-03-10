<?php

include "connection.php";

$ID = $_GET["ID"];

$id = $_POST["id"];
$shopname = $_POST["shopname"];
$Name = $_POST["Name"];
$Description = $_POST["Description"];
$category = $_POST["category"];
$brand = $_POST["brand"];
$color = $_POST["color"];
$size = $_POST["size"];


$UpdateProdVersiion = $_POST["SelleUpdateProdVersiion"];
$UpProMeterial = $_POST["SelleUpProMeterial"];
$UpProVersion = $_POST["SelleUpProVersion"];
$UpProCapability = $_POST["SelleUpProCapability"];
$UpSubDesc = $_POST["SelleUpSubDesc"];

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


        } if ( !empty($_FILES["SelleUpsubTagimg1"])) {
            $imgPath1 = "assets/desdcripimg/image1/" . uniqid() . $_FILES["SelleUpsubTagimg1"]["name"];
            move_uploaded_file($_FILES["SelleUpsubTagimg1"]["tmp_name"], $imgPath1);
        } if (!empty($_FILES["SelleUpsubTagimg2"])) {
            $imgPath2 = "assets/desdcripimg/image2/" . uniqid() . $_FILES["SelleUpsubTagimg2"]["name"];
            move_uploaded_file($_FILES["SelleUpsubTagimg2"]["tmp_name"], $imgPath2);
        } if (!empty($_FILES["SelleUpsubTagimg3"])) {
            $imgPath3 = "assets/desdcripimg/image3/" . uniqid() . $_FILES["SelleUpsubTagimg3"]["name"];
            move_uploaded_file($_FILES["SelleUpsubTagimg3"]["tmp_name"], $imgPath3);
        } if (!empty($_FILES["SelleUpsubTagimg4"])) {
            $imgPath4 = "assets/desdcripimg/image4/" . uniqid() . $_FILES["SelleUpsubTagimg4"]["name"];
            move_uploaded_file($_FILES["SelleUpsubTagimg4"]["tmp_name"], $imgPath4);
        }



        Database::iud("UPDATE `product` SET `seller_id`='$shopname', `name`='$Name',`discription`='$Description',`prodimg`='$imgPath',`brand_id`='$brand',`color_id`='$color',`size_id`='$size',`category_id`='$category',`version_id`='$UpdateProdVersiion',`subdes`='$UpSubDesc',`meterial`='$UpProMeterial',`version`='$UpProVersion',`capability`='$UpProCapability',`subimg1`='$imgPath1',`subimg2`='$imgPath2',`subimg3`='$imgPath3',`subimg4`='$imgPath4' WHERE `id`='$id'");
        echo ("success");
    }
}
