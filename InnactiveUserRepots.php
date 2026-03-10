<?php
include "connection.php";
$InnactiveuserData = $_POST["InnactiveUser"];

?>
<table class="table table-info table-striped ">
    <thead>
        <tr>
            <th>Id</th>
            <th>Image</th>
            <th>Name</th>
            <th>Email Address</th>
            <th>Mobile</th>
            <th>Address</th>
            <th>P Code</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $rs = Database::search("SELECT * FROM `user`WHERE `status`='0'");
        $number = $rs->num_rows;


        for ($x = 0; $x < $number; $x++) {
            $data = $rs->fetch_assoc();
            $uid = $data["id"];

        ?>
            <tr>
                <td id="idd"><?php echo ($data["id"]); ?></td>
                <td><img style="width: 50px; border-radius: 50px; cursor: pointer; border:3px solid blue; height: 50px;" src="<?php echo ($data["userimg"]); ?>"></td>
                <td><?php echo ($data["first_name"]); ?>&nbsp;<?php echo ($data["last_name"]); ?></td>
                <td><?php echo ($data["email"]); ?></td>
                <td><?php echo ($data["mobile"]); ?></td>
                <?php
                $usadrs = Database::search("SELECT * FROM `user_address` WHERE `user_id`='$uid'");
                $uradata = $usadrs->fetch_assoc();
                if ($usadrs->num_rows > 0) {
                ?>
                    <td><?php echo ($uradata["address"]); ?></td>
                    <td><?php echo ($uradata["postal_code"]); ?></td>
                <?php
                } else {
                ?>
                    <td>No Address</td>
                    <td>No Postal code</td>
                <?php
                }
                ?>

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
