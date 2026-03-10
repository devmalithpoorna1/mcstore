<table class="table table-striped ">
    <thead>
        <tr>
            <th>#</th>
            <th>Product Image</th>
            <th>Product Name</th>
            <th>Prices</th>
            <th>Quantity</th>
            <th>Shop Name</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php
        include "connection.php";
        $stockpage = 1;
        if (isset($_GET["stockpage"]) && $_GET["stockpage"] > 1) {
            $stockpage = $_GET["stockpage"];
        }

        $rs = Database::search("SELECT * FROM `stock_details`");
        $num = $rs->num_rows;
        $stockresultsperPage = 8;
        $numofpage = ceil($num / $stockresultsperPage);
        $pageresult = ($stockpage - 1) * $stockresultsperPage;

        $rs3 = Database::search("SELECT * FROM `stock_product_details`WHERE `product_type`='1' LIMIT $stockresultsperPage OFFSET $pageresult");


        $num3 = $rs3->num_rows;
        for ($x = 0; $x < $num3; $x++) {
            $row = $rs3->fetch_assoc();
        ?>
            <tr class="table-info">
                <td><?php echo ($row["id"]); ?></td>
                <td><img style="width: 30px;cursor: pointer;  height: 30px;" src="<?php echo ($row["prodimg"]); ?>"></td>
                <td><?php echo ($row["name"]); ?></td>
                <td><?php echo ($row["price"]); ?></td>
                <td><?php echo ($row["qty"]); ?></td>
                <td><?php echo ($row["shop_name"]); ?></td>
                <td>
                    <?php

                    if ($row["status"] == '1') {
                    ?>
                        <button class="btn btn-success w-100" onclick="ChangeStockStatus(<?php echo ($row['id']); ?> ,0);">Active</button>
                    <?php
                    } else {
                    ?>
                        <button class="btn btn-danger w-100" onclick="ChangeStockStatus(<?php echo ($row['id']); ?> ,1);">Deactive</button>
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
            <a class="page-link" aria-label="Next" <?php if ($stockpage < $numofpage) { ?> onclick="AdmStockLoade(<?php echo ($stockpage - 1); } ?>);" ?>
                Priviose
            </a>
        </li>
        <?php

        for ($i = 1; $i <= $numofpage; $i++) {
            if ($i == $stockpage) {
        ?>


                <li class="page-item active"><a class="page-link" onclick="AdmStockLoade(<?php echo ($i); ?>)"><?php echo ($i); ?></a>
                </li>
            <?php
            } else {
            ?>
                <li class="page-item"><a class="page-link" onclick="AdmStockLoade(<?php echo ($i); ?>)"><?php echo ($i); ?></a></li>
            <?php
            }
            ?>
        <?Php

        }
        ?>


        <li class="page-item">
            <a class="page-link" aria-label="Next" <?php if ($stockpage < $numofpage) { ?> onclick="AdmStockLoade(<?php echo ($stockpage + 1); } ?>);" ?>
                Next
            </a>
        </li>

    </ul>
</nav>