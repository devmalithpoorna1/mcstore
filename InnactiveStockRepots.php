<?php
include "connection.php";
$Innactivestock = $_POST["AdminInnacStockReports"];

?>
<table class="table table-info table-striped ">
    <thead>
        <tr>
            <th>Id</th>
            <th>Shop Name</th>
            <th>Product Image</th>
            <th>Product Name</th>
            <th>Quantity</th>
            <th>Prices</th>
            <th>status</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $rs2 = Database::search("SELECT * FROM `product`INNER JOIN `seller` ON `product`.seller_id=`seller`.seller_id 
WHERE `seller`.seller_id='" . $Innactivestock . "';
");

        $num2 = $rs2->num_rows;
        if ($num2 > 0) {

        ?>
            <?php
            $rs = Database::search("SELECT * FROM `stock_details` WHERE `status`='0'AND `seller_id`='$Innactivestock'");
            $number = $rs->num_rows;


            for ($x = 0; $x < $number; $x++) {
                $data = $rs->fetch_assoc();

            ?>
                <tr>
                    <td id="idd"><?php echo ($data["id"]); ?></td>
                    <td><?php echo ($data["shop_name"]); ?></td>
                    <td><img style="width: 50px; border-radius: 50px; cursor: pointer; border:3px solid blue; height: 50px;" src="<?php echo ($data["prodimg"]); ?>"></td>
                    <td><?php echo ($data["name"]); ?></td>
                    <td><?php echo ($data["qty"]); ?></td>
                    <td><?php echo ($data["price"]); ?></td>
                    <td>
                        <?php
                        if ($data["status"] == '1') {
                            echo ("Active");
                        } else {
                            echo ("Deactive");
                        }
                        ?>
                </tr>
            <?php
            }
            ?>
    </tbody>
</table>
<?php
        }
