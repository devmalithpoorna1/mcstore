<?php

include "connection.php";
$ShopName = $_POST["ProductShopp"];
$Name = $_POST["productName"];
$Description = $_POST["ProductDesc"];
$Category = $_POST["ProductCat"];
$Brand = $_POST["ProductBrand"];
$Color = $_POST["ProductColor"];
$Size = $_POST["ProductSize"];


$RegSubDescrip = $_POST["RegSubDescrip"];
$RegMete = $_POST["RegMete"];
$RegVers = $_POST["RegVers"];
$Regcapa = $_POST["Regcapa"];
$ProductVersioon = $_POST["ProductVersioon"];


if (empty($ShopName)) {
    echo ("Please Select The Your Shop Name");
} elseif (empty($Name)) {
    echo ("Please Enter The Product Name");
} else if (empty($Description)) {
    echo ("Please Enter Product Description");
} else if (empty($Category)) {
    echo ("Please Select Product Category");
} else if (empty($Brand)) {
    echo ("Please Select Product nd");
} else if (empty($Color)) {
    echo ("Please Select Product Color");
} else if (empty($Size)) {
    echo ("Select the size only if your product has a size. Or mention \"NO SIZE\". ");
} else if (empty($ProductVersioon)) {
    echo (" select the version only if your product has a version. Or mention \"NO version\".");
} else if (empty($RegMete)) {
    echo ("Please Enter Product Meterial");
} else if (empty($_FILES["ProductImage"])) {
    echo ("Please Select Product Image");
} else if (empty($_FILES["RegSubImage1"])) {
    echo ("Please Select Product Description  Image 1");
} else if (empty($_FILES["RegSubImage2"])) {
    echo ("Please Select Product Description  Image 2");
} else if (empty($_FILES["RegSubImage3"])) {
    echo ("Please Select Product Description  Image 3");
} else if (empty($_FILES["RegSubImage4"])) {
    echo ("Please Select Product Description  Image 4");
} else {
    $rs = Database::search("SELECT * FROM `product` WHERE `name`='$Name'");
    $num = $rs->num_rows;
    if ($num > 0) {
        echo ("The Product has entered");
    } else { 
        $imgPath = "assets/productimg/" . $_FILES["ProductImage"]["name"];
        move_uploaded_file($_FILES["ProductImage"]["tmp_name"], $imgPath);

        $imgPath1 = "assets/desdcripimg/image1/" .uniqid(). $_FILES["RegSubImage1"]["name"];
        move_uploaded_file($_FILES["RegSubImage1"]["tmp_name"], $imgPath1);

        $imgPath2 = "assets/desdcripimg/image2/".uniqid() . $_FILES["RegSubImage2"]["name"];
        move_uploaded_file($_FILES["RegSubImage2"]["tmp_name"], $imgPath2);

        $imgPath3 = "assets/desdcripimg/image3/" .uniqid(). $_FILES["RegSubImage3"]["name"];
        move_uploaded_file($_FILES["RegSubImage3"]["tmp_name"], $imgPath3);

        $imgPath4 = "assets/desdcripimg/image4/".uniqid() . $_FILES["RegSubImage4"]["name"];
        move_uploaded_file($_FILES["RegSubImage4"]["tmp_name"], $imgPath4);

    

        Database::iud("INSERT INTO `product`(`name`,`discription`,`prodimg`,`brand_id`,`color_id`,`size_id`,`category_id`,`seller_id`,`subdes`,`meterial`,`version`,`capability`,`subimg1`,`subimg2`,`subimg3`,`subimg4`,`version_id`) VALUE ('$Name','$Description','$imgPath','$Brand','$Color','$Size','$Category','$ShopName','$RegSubDescrip','$RegMete','$RegVers','$Regcapa','$imgPath1 ','$imgPath2','$imgPath3','$imgPath4','$ProductVersioon')");
        echo ("success");
    }
}
