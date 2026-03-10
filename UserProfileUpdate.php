<?php
include "connection.php";
$uproid = $_POST["uproid"];
$ufname = $_POST["ufname"];
$ulname = $_POST["ulname"];
$uemail = $_POST["uemail"];
$umobile = $_POST["umobile"];
$uprovince = $_POST["uprovince"];
$udistrict = $_POST["udistrict"];
$uprocity = $_POST["uprocity"];
$upcode = $_POST["upcode"];
$uaddress = $_POST["uaddress"];


if (empty($ufname)) {
    echo ("Plase Enter The Your First Name");
} else if (empty($ulname)) {
    echo ("Plase Enter The Last Name");
} else if (empty($uemail)) {
    echo ("Plase Enter The Emaill Address");
} else if (empty($umobile)) {
    echo ("Plase Enter The Mobile Number");
} else {
    $rs =  Database::search("SELECT * FROM `user` WHERE `id` !='$uproid' AND (`first_name`='$ufname' AND`last_name`='$ulname' AND `email`='$uemail' AND `mobile`='$umobile')");
    $num = $rs->num_rows;

    if ($num > 0) {
        echo ("the User you are going to update is already in the list");
    } else {
        $rs2 = Database::search("SELECT * FROM `user` WHERE `id`='$uproid'");
        $data = $rs2->fetch_assoc();
        Database::iud("UPDATE `user` SET `first_name`='$ufname',`last_name`='$ulname',`email`='$uemail',`mobile`='$umobile' WHERE `id`='$uproid'");
        $rs3 = Database::search("SELECT * FROM `user_address` WHERE `user_id`='$uproid' ");
        $num3 = $rs3->num_rows;

        if ($num3 > 0) {
            // Update
            Database::iud("UPDATE `user_address` SET `address`='$uaddress', `city`='$uprocity', `postal_code`='$upcode' ,`provinces_id`= '$uprovince',`districts_id`='$udistrict' WHERE user_id='$uproid' ");
        } else {
            // insert
            Database::iud("INSERT INTO `user_address`(`user_id`,`address`,`city`,`postal_code`,`provinces_id`,`districts_id`) VALUES ('$uproid','$uaddress','$uprocity','$upcode','2','11')");
        }
        echo "success";
    }
}
