<?php

include "connection.php";

$OD = $_GET["OD"];
 


$SelDashShopName = $_POST["SelDashShopName"];
$SellName = $_POST["SellName"];
$SellDesc = $_POST["SellDesc"];
$SellCate = $_POST["SellCate"];
$SellBrand = $_POST["SellBrand"];
$SellColo = $_POST["SellColo"];
$SellSize = $_POST["SellSize"];
$SellVers = $_POST["SellVers"];
$SellMete = $_POST["SellMete"];
$SellSubVer = $_POST["SellSubVer"];
$SellCapabili = $_POST["SellCapabili"];
$SellSubDesc = $_POST["SellSubDesc"];



if (empty($SellName)) {
    echo ("Please Enter The Product Name");
} else if (empty($SellDesc)) {
    echo ("Please Enter Product Description");
} else if (empty($SellCate)) {
    echo ("Please Select Product Category");
} else if (empty($SellBrand)) {
    echo ("Please Select Product brand");
} else if (empty($SellColo)) {
    echo ("Please Select Product Color");
} else if (empty($SellSize)) {
    echo ("Select the size only if your product has a size. Or mention \"NO SIZE\". ");
} else if (empty($SellVers)) {
    echo (" select the version only if your product has a version. Or mention \"NO version\".");
} else if (empty($SellMete)) {
    echo ("Please Enter Product Meterial");
} else if (empty($_FILES["SellProduImg"])) {
    echo ("Please Select Product Image");
} else if (empty($_FILES["SellImg1"])) {
    echo ("Please Select Product Description  Image 1");
} else if (empty($_FILES["SellImg2"])) {
    echo ("Please Select Product Description  Image 2");
} else if (empty($_FILES["SellImg3"])) {
    echo ("Please Select Product Description  Image 3");
} else if (empty($_FILES["SellImg4"])) {
    echo ("Please Select Product Description  Image 4");
} else {
    $rs = Database::search("SELECT * FROM `product` WHERE `name`='$SellName'");
    $num = $rs->num_rows;
    if ($num > 0) {
        echo ("The Product has entered");
    } else {
        $imgPath = "assets/productimg/" . $_FILES["SellProduImg"]["name"];
        move_uploaded_file($_FILES["SellProduImg"]["tmp_name"], $imgPath);

        $imgPath1 = "assets/desdcripimg/image1/" . uniqid() . $_FILES["SellImg1"]["name"];
        move_uploaded_file($_FILES["SellImg1"]["tmp_name"], $imgPath1);

        $imgPath2 = "assets/desdcripimg/image2/" . uniqid() . $_FILES["SellImg2"]["name"];
        move_uploaded_file($_FILES["SellImg2"]["tmp_name"], $imgPath2);

        $imgPath3 = "assets/desdcripimg/image3/" . uniqid() . $_FILES["SellImg3"]["name"];
        move_uploaded_file($_FILES["SellImg3"]["tmp_name"], $imgPath3);

        $imgPath4 = "assets/desdcripimg/image4/" . uniqid() . $_FILES["SellImg4"]["name"];
        move_uploaded_file($_FILES["SellImg4"]["tmp_name"], $imgPath4);



        Database::iud("INSERT INTO `product`(`name`,`discription`,`prodimg`,`brand_id`,`color_id`,`size_id`,`category_id`,`seller_id`,`subdes`,`meterial`,`version`,`capability`,`subimg1`,`subimg2`,`subimg3`,`subimg4`,`version_id`) VALUE ('$SellName','$SellDesc','$imgPath','$SellBrand','$SellColo','$SellSize','$SellCate','$OD','$SellSubDesc','$SellMete','$SellSubVer','$SellCapabili','$imgPath1 ','$imgPath2','$imgPath3','$imgPath4','$SellVers')");
        echo ("success");
    }
}
