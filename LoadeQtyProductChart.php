<?php

include "connection.php";


$tprs = Database::search("SELECT * FROM `stock_product_details`");

$data = [];
$labels = [];


for ($x = 0; $x < $tprs->num_rows; $x++) {
    $row = $tprs->fetch_assoc();
    $labels[] = $row["name"];
    $data[] = $row["qty"];
}
$json = [];
$json["data"] = $data;
$json["labels"] = $labels;

echo json_encode($json);
