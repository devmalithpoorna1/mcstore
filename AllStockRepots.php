<?php
include "connection.php";
$stock = $_POST["AdminAllStockReports"];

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
                $rs = Database::search("SELECT * FROM `stock_details`");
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
                        </td>
                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
<?php

