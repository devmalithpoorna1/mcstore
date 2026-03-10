<?php

include "connection.php";

$usrs = Database::search("SELECT * FROM `seller`");
$data = [];
$labels = [];
$qty = 0;

for ($x = 0; $x < $usrs->num_rows; $x++) {
    $usdate = $usrs->fetch_assoc();
    $tprs = Database::search("SELECT * FROM `stock_product_details` WHERE `seller_id`='" . $usdate["seller_id"] . "'");
    $trnum = $tprs->num_rows;
    if ($trnum > 0) {
        $labels[] = $usdate["shop_name"];
        $data[] = $trnum;

    }
  

}


$json = [];
$json["data"] = $data;
$json["labels"] = $labels;

echo json_encode($json);
