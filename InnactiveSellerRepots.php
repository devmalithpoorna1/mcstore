<?php
include "connection.php";
$innactiveuser = $_POST["InnactiveSeller"];

?>
        <table class="table table-info table-striped ">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Shop Name</th>
                    <th>Email Address</th>
                    <th>Mobile</th>
                    <th>Address</th>
                    <th>P Code</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $rs = Database::search("SELECT * FROM `seller` WHERE `status`='0'");
                $number = $rs->num_rows;


                for ($x = 0; $x < $number; $x++) {
                    $data = $rs->fetch_assoc();

                ?>
                    <tr>
                        <td id="idd"><?php echo ($data["seller_id"]); ?></td>
                        <td><img style="width: 50px; border-radius: 50px; cursor: pointer; border:3px solid blue; height: 50px;" src="<?php echo ($data["shop_img"]); ?>"></td>
                        <td><?php echo ($data["first_name"]); ?>&nbsp;<?php echo ($data["last_name"]); ?></td>
                        <td><?php echo ($data["shop_name"]); ?></td>
                        <td><?php echo ($data["email"]); ?></td>
                        <td><?php echo ($data["mobile"]); ?></td>
                        <td><?php echo ($data["address"]); ?></td>
                        <td><?php echo ($data["postal_code"]); ?></td>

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

