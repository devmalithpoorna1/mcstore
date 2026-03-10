<?php
include "connection.php";
$id = $_GET["id"];
$SellProId=$_POST["SellProId"];
$SellFirstName = $_POST["SellFirstName"];
$SellLastName = $_POST["SellLastName"];
$SellEmail = $_POST["SellEmail"];
$SellShopNam = $_POST["SellShopNam"];
$SellNumbe = $_POST["SellNumbe"];
$SellPostal = $_POST["SellPostal"];
$SellAddress = $_POST["SellAddress"];


if (empty($SellFirstName)) {
    echo ("Plase Enter The Your First Name");
} else if (empty($SellLastName)) {
    echo ("Plase Enter The Last Name");
} else if (empty($SellEmail)) {
    echo ("Plase Enter The Emaill Address");
} else if (empty($SellNumbe)) {
    echo ("Plase Enter The Mobile Number");
} else if (empty($SellShopNam)) {
    echo ("Plase Enter Shop Name");
} else {
    $rs =  Database::search("SELECT * FROM `seller` WHERE `seller_id` !='$id' AND (`first_name`='$SellFirstName' AND`last_name`='$SellLastName' AND `email`='$SellEmail' AND `mobile`='$SellNumbe' AND `shop_name`='$SellShopNam' AND `seller_id`='$SellProId')");
    $num = $rs->num_rows;

    if ($num > 0) {
        echo ("the Seller you are going to update is already in the list");
    } else {
        $rs2 = Database::search("SELECT * FROM `seller` WHERE `seller_id`='$id'");
        $data = $rs2->fetch_assoc();
        Database::iud("UPDATE `seller` SET `first_name`='$SellFirstName',`last_name`='$SellLastName',`email`='$SellEmail',`mobile`='$SellNumbe',`shop_name`='$SellShopNam',`address`='$SellAddress',`postal_code`='$SellPostal' WHERE `seller_id`='$id'");
        echo ("success");
    }
}
