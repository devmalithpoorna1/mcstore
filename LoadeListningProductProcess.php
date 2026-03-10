<table class="table table-striped">
    <thead>
        <tr>
            <th>#</th>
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
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
        include "connection.php";
        $listpage = 1;
        if (isset($_GET["listpage"]) && $_GET["listpage"] > 1) {
            $listpage = $_GET["listpage"];
        }

        $rs = Database::search("SELECT * FROM `stock` ");
        $num = $rs->num_rows;
        $ProductresultsperPage = 20;
        $numofpage = ceil($num / $ProductresultsperPage);
        $pageresult = ($listpage - 1) * $ProductresultsperPage;

        $rs3 = Database::search("SELECT * FROM `stock_product_details`WHERE `product_type`='0' LIMIT $ProductresultsperPage OFFSET $pageresult");


        $num3 = $rs3->num_rows;
        for ($x = 0; $x < $num3; $x++) {
            $row = $rs3->fetch_assoc();
        ?>
            <tr>
                <td id="idd"><?php echo ($row["stock_id"]); ?></td>
                <td><?php echo ($row["shop_name"]); ?></td>
                <td><img style="width: 50px; border-radius: 50px; cursor: pointer; border:3px solid blue; height: 50px;" src="<?php echo ($row["prodimg"]); ?>"></td>
                <td><?php echo ($row["name"]); ?></td>
                <td><?php echo ($row["cat_name"]); ?></td>
                <td><?php echo ($row["brand_name"]); ?></td>
                <td><?php echo ($row["size_name"]); ?></td>
                <td><?php echo ($row["ver_name"]); ?></td>
                <td><?php echo ($row["color_name"]); ?></td>
                <td><?php echo ($row["qty"]); ?></td>
                <td><?php echo ($row["price"]); ?></td>
                <td>
                    <?php

                    if ($row["product_type"] == '1') {
                    ?>
                        <button class="btn btn-danger w-100" onclick="ChangeProductList(<?php echo ($row['id']); ?> ,0);">cancel</button>
                    <?php
                    } else {
                    ?>
                        <button class="btn btn-primary w-100" onclick="ChangeProductList(<?php echo ($row['id']); ?> ,1);">Ok</button>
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
            <a class="page-link" aria-label="Previous" <?php if ($listpage < $numofpage) ?> onclick="loadeProduct(<?php echo ($listpage - 1); ?>);" <?php ?>>
                Priviose
            </a>
        </li>
        <?php

        for ($i = 1; $i <= $numofpage; $i++) {
            if ($i == $listpage) {
        ?>


                <li class="page-item active"><a class="page-link" onclick="loadeProduct(<?php echo ($i); ?>)"><?php echo ($i); ?></a>
                </li>
            <?php
            } else {
            ?>
                <li class="page-item"><a class="page-link" onclick="loadeProduct(<?php echo ($i); ?>)"><?php echo ($i); ?></a></li>
            <?php
            }
            ?>
        <?Php

        }
        ?>


        <li class="page-item">
            <a class="page-link" aria-label="Next" <?php if ($listpage < $numofpage) ?> onclick="loadeProduct(<?php echo ($listpage + 1); ?>);" ?>
                Next
            </a>
        </li>

    </ul>
</nav>




