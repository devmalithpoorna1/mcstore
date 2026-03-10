<?php

include "connection.php";

$usrs = Database::search("SELECT * FROM `color`");
$data = [];
$labels = [];
$qty = 0;

for ($x = 0; $x < $usrs->num_rows; $x++) {
    $usdate = $usrs->fetch_assoc();
    $tprs = Database::search("SELECT * FROM `stock_product_details` WHERE `color_id`='" . $usdate["color_id"] . "'");
    $trnum = $tprs->num_rows;
    if ($trnum > 0) {
        // for ($i = 0; $i < $trnum; $i++) {
        //     $row = $tprs->fetch_assoc();
       
        // }
        $labels[] = $usdate["color_name"];
        $data[] = $trnum;

    }
  

}


$json = [];
$json["data"] = $data;
$json["labels"] = $labels;

echo json_encode($json);
