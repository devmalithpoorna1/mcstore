<?php

include "connection.php";

$usrs = Database::search("SELECT * FROM `brand`");
$data = [];
$labels = [];
$qty = 0;

for ($x = 0; $x < $usrs->num_rows; $x++) {
    $usdate = $usrs->fetch_assoc();
    $tprs = Database::search("SELECT * FROM `stock_product_details` WHERE `brand_id`='" . $usdate["brand_id"] . "'");
    $trnum = $tprs->num_rows;
    if ($trnum > 0) {
       
        $labels[] = $usdate["brand_name"];
        $data[] = $trnum;

    }
  

}


$json = [];
$json["data"] = $data;
$json["labels"] = $labels;

echo json_encode($json);
