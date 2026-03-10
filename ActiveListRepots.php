<?php
include "connection.php";
$activeList = $_POST["AdminActiveListReports"];

?>
<table class="table table-info table-striped ">
    <thead>
        <tr>
            <th>Id</th>
            <th>Shop Name</th>
            <th>Product Image</th>
            <th>Product Name</th>
            <th>Category</th>
            <th>Brand</th>
            <th>Size</th>
            <th>Version</th>
            <th>Color</th>
            <th>Qty</th>
            <th>Price</th>
           
        </tr>
    </thead>
    <tbody>
        <?php
        $rs2 = Database::search("SELECT * FROM `product`INNER JOIN `seller` ON `product`.seller_id=`seller`.seller_id 
WHERE `seller`.seller_id='" . $activeList . "';
");

        $num2 = $rs2->num_rows;
        if ($num2 > 0) {

        ?>
            <?php
            $rs = Database::search("SELECT * FROM `stock_product_details` WHERE `product_type`='0'AND `seller_id`='$activeList'");
            $number = $rs->num_rows;


            for ($x = 0; $x < $number; $x++) {
                $data = $rs->fetch_assoc();

            ?>
                <tr>
                    <td id="idd"><?php echo ($data["stock_id"]); ?></td>
                    <td><?php echo ($data["shop_name"]); ?></td>
                    <td><img style="width: 50px; border-radius: 50px; cursor: pointer; border:3px solid blue; height: 50px;" src="<?php echo ($data["prodimg"]); ?>"></td>
                    <td><?php echo ($data["name"]); ?></td>
                    <td><?php echo ($data["cat_name"]); ?></td>
                    <td><?php echo ($data["brand_name"]); ?></td>
                    <td><?php echo ($data["size_name"]); ?></td>
                    <td><?php echo ($data["ver_name"]); ?></td>
                    <td><?php echo ($data["color_name"]); ?></td>
                    <td><?php echo ($data["qty"]); ?></td>
                    <td><?php echo ($data["price"]); ?></td>
                </tr>
            <?php
            }
            ?>
    </tbody>
</table>
<?php
        }
