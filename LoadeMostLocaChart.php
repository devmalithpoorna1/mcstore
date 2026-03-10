<?php

include "connection.php";

$usrs = Database::search("SELECT * FROM `provinces`");
$data = [];
$labels = [];
$qty = 0;

for ($x = 0; $x < $usrs->num_rows; $x++) {
    $usdate = $usrs->fetch_assoc();
    $tprs = Database::search("SELECT * FROM `order_address` WHERE `provinces_id`='" . $usdate["id"] . "'");
    $trnum = $tprs->num_rows;
    if ($trnum > 0) {
        $labels[] = $usdate["name_si"];
        $data[] = $trnum;

    }
  

}


$json = [];
$json["data"] = $data;
$json["labels"] = $labels;

echo json_encode($json);
