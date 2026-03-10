<?php
include "connection.php";
$seller_id = $_POST["ModalStocdata"];

$rs = Database::search("SELECT * FROM `product`INNER JOIN `seller` ON `product`.seller_id=`seller`.seller_id 
WHERE `seller`.seller_id='" . $seller_id . "';
");

$num = $rs->num_rows;
if ($num > 0) {

?>
    <label class="form-label" for="">Product Name</label>
    <select class="form-select border-dark" name="" id="ModalAdStockPrame">
        <option value="0">Select Product</option>
        <?php
        $rs2 =   Database::search("SELECT * FROM `product_details` WHERE `prdocut_status`='1' AND `seller_id`='" . $seller_id . "'");
        $num2 = $rs2->num_rows;

        for ($x = 0; $x < $num2; $x++) {
            $row = $rs2->fetch_assoc();
        ?>
            <option value="<?php echo ($row["id"]) ?>"><?php echo ($row["name"] . "-" . $row["brand_name"] . "-" . $row["color_name"]) ?></option>

        <?php
        }
        ?>
    </select>
<?php
}
?>