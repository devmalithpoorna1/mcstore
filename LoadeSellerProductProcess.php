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
            <th>Status</th>
            <th>Update</th>
            <th>Action</th>

        </tr>
    </thead>
    <tbody>
        <?php
        include "connection.php";
        $sellerProdupage = 1;
        if (isset($_GET["sellerProdupage"]) && $_GET["sellerProdupage"] > 1) {
            $sellerProdupage = $_GET["sellerProdupage"];
        }
        $SelProdectId = $_POST["SelProdectId"];

        $rs = Database::search("SELECT * FROM `product_details` WHERE `seller_id`='$SelProdectId'");
        $num = $rs->num_rows;
        $SellerProductresultsperPage = 8;
        $numofpage = ceil($num / $SellerProductresultsperPage);
        $pageresult = ($sellerProdupage - 1) * $SellerProductresultsperPage;

        $rs3 = Database::search("SELECT * FROM `product_details`WHERE `product_type`='1' AND `seller_id`='$SelProdectId' LIMIT $SellerProductresultsperPage OFFSET $pageresult");


        $num3 = $rs3->num_rows;
        for ($x = 0; $x < $num3; $x++) {
            $row = $rs3->fetch_assoc();
        ?>
            <tr>
                <td id="idd"><?php echo ($row["id"]); ?></td>
                <td><img style="width: 50px; border-radius: 50px; cursor: pointer; border:3px solid blue; height: 50px;" src="<?php echo ($row["prodimg"]); ?>"></td>
                <td><?php echo ($row["name"]); ?></td>
                <td><?php echo ($row["cat_name"]); ?></td>
                <td><?php echo ($row["brand_name"]); ?></td>
                <td><?php echo ($row["color_name"]); ?></td>
                <td><?php echo ($row["size_name"]); ?></td>
                <td><?php echo ($row["ver_name"]); ?></td>
                <td>
                    <?php

                    if ($row["prdocut_status"] == '1') {
                    ?>
                        <button class="btn btn-success w-100" onclick="ChangeProductStatus(<?php echo ($row['id']); ?> ,0);">Active</button>
                    <?php
                    } else {
                    ?>
                        <button class="btn btn-danger w-100" onclick="ChangeProductStatus(<?php echo ($row['id']); ?> ,1);">Deactive</button>
                    <?php

                    }

                    ?>
                </td>
                <td>
                    <button class="btn btn-danger w-100" onclick="SellerLoadeUpdateProducts(<?php echo ($row['id']); ?> );">UPDate</button>
                </td>
                <td>
                    <?php
                    if ($row["admin_status"] == '1') {
                    ?>
                        <h6 class="fw-bold text-primary"><?php echo ("Allow"); ?></h6>

                    <?php
                    } else {
                    ?>
                        <h6 class="fw-bold text-danger"><?php echo ("Banded"); ?></h6>

                    <?php
                    }

                    ?>

                </td>

            </tr>
        <?php
        }
        ?>
    </tbody>
</table>
<nav class="mt-3">
    <ul class="pagination justify-content-center" style="cursor: pointer;">


        <li class="page-item ">
            <a class="page-link" aria-label="Previous" <?php if ($sellerProdupage < $numofpage) ?> onclick="SellerProduct(<?php echo ($sellerProdupage - 1); ?>);" <?php ?>>
                Priviose
            </a>
        </li>
        <?php

        for ($i = 1; $i <= $numofpage; $i++) {
            if ($i == $sellerProdupage) {
        ?>


                <li class="page-item active"><a class="page-link" onclick="SellerProduct(<?php echo ($i); ?>)"><?php echo ($i); ?></a>
                </li>
            <?php
            } else {
            ?>
                <li class="page-item"><a class="page-link" onclick="SellerProduct(<?php echo ($i); ?>)"><?php echo ($i); ?></a></li>
            <?php
            }
            ?>
        <?Php

        }
        ?>


        <li class="page-item">
            <a class="page-link" aria-label="Next" <?php if ($sellerProdupage < $numofpage) { ?> onclick="SellerProduct(<?php echo ($sellerProdupage + 1);
                                                                                                                    } ?>);" ?>
                Next
            </a>
        </li>

    </ul>
</nav>