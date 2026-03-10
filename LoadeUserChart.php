<?php

include "connection.php";

$usrs = Database::search("SELECT * FROM `user`");
$data = [];
$labels = [];

for ($x = 0; $x < $usrs->num_rows; $x++) {
    $usdate = $usrs->fetch_assoc();
    $tprs = Database::search("SELECT * FROM `order_details` WHERE `user_id`='" . $usdate["id"] . "'");
    $trnum = $tprs->num_rows;
    if ($trnum > 0) {
        $labels[] = $usdate["first_name"];
        $data[] = $trnum;

    }
  

}


$json = [];
$json["data"] = $data;
$json["labels"] = $labels;

echo json_encode($json);
