<?php

include "connection.php";

$id = $_GET["id"];

$rs =   Database::search("SELECT * FROM `report` WHERE `re_id` = '$id'");
$num = $rs->num_rows;
$date = $rs->fetch_assoc();
if ($num > 0) {
?>
    <div class="col-12 d-flex justify-content-center align-items-center">
        <h6 class="fw-bold"><?php echo ($date["reason"]); ?></h6>
    </div>
    <img src="<?php echo ($date["re_img"]) ?>" alt="" class="col-12" id="SelRimg">
<?php
}
