<table class="table table-striped">
    <thead>
        <tr>
            <th>#</th>
            <th>Product Image</th>
            <th>Product Name</th>
            <th>Category</th>
            <th>Brand</th>
            <th>Color</th>
            <th>Size</th>
            <th>Version</th>
            <th>U Name</th>
            <th>U Address</th>
            <th>U Mobile</th>
            <th>Action</th>

        </tr>
    </thead>
    <tbody>
        <?php
        include "connection.php";
        $SellerOrderPage = 1;
        if (isset($_GET["SellerOrderPage"]) && $_GET["SellerOrderPage"] > 1) {
            $SellerOrderPage = $_GET["SellerOrderPage"];
        }
        $SelProdectId = $_POST["SelProdectId"];

        $rs = Database::search("SELECT * FROM `order_details`");
        $num = $rs->num_rows;
        $OrderProduresultsperPage = 8;
        $numofpage = ceil($num / $OrderProduresultsperPage);
        $pageresult = ($SellerOrderPage - 1) * $OrderProduresultsperPage;

        $rs3 = Database::search("SELECT * FROM `order_details`WHERE  `seller_id`='$SelProdectId' LIMIT $OrderProduresultsperPage OFFSET $pageresult");


        $num3 = $rs3->num_rows;
        for ($x = 0; $x < $num3; $x++) {
            $row = $rs3->fetch_assoc();
        ?>
            <tr>
                <td id="idd"><?php echo ($row["oitemsid"]); ?></td>
                <td><img style="width: 50px; border-radius: 50px; cursor: pointer; border:3px solid blue; height: 50px;" src="<?php echo ($row["prodimg"]); ?>"></td>
                <td><?php echo ($row["name"]); ?></td>
                <td><?php echo ($row["name"]); ?></td>
                <td><?php echo ($row["cat_name"]); ?></td>
                <td><?php echo ($row["brand_name"]); ?></td>
                <td><?php echo ($row["color_name"]); ?></td>
                <td><?php echo ($row["size_name"]); ?></td>
                <td><?php echo ($row["ver_name"]); ?></td>
                <?php
                $ordeusrs = Database::search("SELECT * FROM `user` WHERE `id`='" . $row["user_id"] . "'");
                $ordeusdata = $ordeusrs->fetch_assoc();
                $orusadrs = Database::search("SELECT * FROM `order_address` WHERE `user_id`='" . $row["user_id"] . "'");
                $orusadata = $orusadrs->fetch_assoc();
                ?>

                <td><?php echo ($ordeusdata["first_name"] . "" . $ordeusdata["last_name"]); ?></td>
                <td><?php echo ($orusadata["address"]); ?></td>
                <td><?php echo ($ordeusdata["mobile"]); ?></td>
                <?php
                if ($row["dele_status"] == '1') {
                ?>
                    <td><button type="button" class="btn btn-success" disabled>Delivered</button></td>
                <?php
                }else{
                    ?>
                    <td><button type="button" class="btn btn-outline-secondary" disabled>Shipping</button></td>
                    <?php

                }
                ?>

            </tr>
        <?php
        }
        ?>
    </tbody>
</table>
<nav class="mt-3">
    <ul class="pagination justify-content-center" style="cursor: pointer;">


        <li class="page-item ">
            <a class="page-link" aria-label="Previous" <?php if ($SellerOrderPage < $numofpage) ?> onclick="OrderProdu(<?php echo ($SellerOrderPage - 1); ?>);" <?php ?>>
                Priviose
            </a>
        </li>
        <?php

        for ($i = 1; $i <= $numofpage; $i++) {
            if ($i == $SellerOrderPage) {
        ?>


                <li class="page-item active"><a class="page-link" onclick="OrderProdu(<?php echo ($i); ?>)"><?php echo ($i); ?></a>
                </li>
            <?php
            } else {
            ?>
                <li class="page-item"><a class="page-link" onclick="OrderProdu(<?php echo ($i); ?>)"><?php echo ($i); ?></a></li>
            <?php
            }
            ?>
        <?Php

        }
        ?>


        <li class="page-item">
            <a class="page-link" aria-label="Next" <?php if ($SellerOrderPage < $numofpage) { ?> onclick="OrderProdu(<?php echo ($SellerOrderPage + 1);
                                                                                                                    } ?>);" ?>
                Next
            </a>
        </li>

    </ul>
</nav>