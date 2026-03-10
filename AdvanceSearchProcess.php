<?php
include "connection.php";
include "AdvanceSearch.php";

$cat = $_POST['cat'];
$bra = $_POST['bra'];
$col = $_POST['col'];
$siz = $_POST['siz'];
$ver = $_POST['ver'];
$minp = $_POST['minp'];
$maxp = $_POST['maxp'];

?>

<div class="searchproductloade col-12 d-flex justify-content-center align-items-center p-1 mt-1">
    <div class="col-11 usesearprod d-flex justify-content-center align-items-center p-2">
        <div class="col-12 d-flex justify-content-center align-items-center">
            <div class="row col-12 d-flex justify-content-center align-items-center gap-2 mt-2">

                <?php

                $page = 1;
                if (isset($_POST['page']) && 1 < $_POST['page']) {
                    $page = $_POST['page'];
                }

                $query = "SELECT * FROM `stock_product_details` ";

                $conditions = [];

                // filter by text
                if (!empty($search)) {
                    $conditions[] = "`name` LIKE '%$search%' ";
                }

                // filter by cat
                if ($cat != 0) {
                    $conditions[] = "`cat_id` = '$cat'";
                }

                // filter by brand
                if ($bra != 0) {
                    $conditions[] = "`brand_id` = '$bra'";
                }

                // filter by size
                if ($col != 0) {
                    $conditions[] = "`size_id` = '$col'";
                }

                // filter by color
                if ($siz != 0) {
                    $conditions[] = "`color_id` = '$siz'";
                }
                // filter by Version
                if ($ver != 0) {
                    $conditions[] = "`vers_id` = '$ver'";
                }

                // filter by price from
                if (!empty($minp) && empty($minp)) {
                    $conditions[] = "`price` >= '$minp'";
                }

                // filter by price from
                if (!empty($maxp) && empty($maxp)) {
                    $conditions[] = "`price` <= '$maxp'";
                }

                // filter by price to
                if (!empty($minp) && !empty($maxp)) {
                    $conditions[] = " `price` BETWEEN '$minp' AND '$maxp' ";
                }

                // filter by price from
                if (!empty($conditions)) {
                    $query .= " WHERE " . implode(" AND ", $conditions);
                }

                $rs = Database::search(($query));
                $num = $rs->num_rows;

                $resultsPerPage = 20;
                $noOfPages = ceil($num / $resultsPerPage);
                $pageResults = ($page - 1) * $resultsPerPage;

                $query .= " LIMIT $resultsPerPage OFFSET $pageResults";
                $rs2 = Database::search($query);
                $num2 = $rs2->num_rows;

                if ($num2 > 0) {
                    for ($x = 0; $x < $num2; $x++) {
                        $row = $rs2->fetch_assoc();
                ?>
                        <a href="ProductSingelView.php?products=<?php echo ($row["stock_id"]); ?>" class="card homeprocard img-thumbnail border-dark mb-1 text-decoration-none">
                            <div class="card-body">
                                <div class="col-12 p-1">
                                    <img src="<?php echo ($row["prodimg"]) ?>" alt="" class="col-12 rounded-3">
                                </div>
                                <div class="col-12 d-flex justify-content-center align-items-center">
                                    <h5 class="text-start text-primary-emphasis">
                                        <?php echo ($row["name"]) ?>
                                    </h5>
                                </div>
                                <div class="col-12 d-flex justify-content-start align-items-center rounded-1">
                                    <h5 class="text-start text-dark">RS:
                                        <?php echo ($row["price"]) ?>
                                    </h5>
                                </div>
                            </div>
                        </a>

                    <?php
                    }
                } else {
                    ?>
                    <div class="col-12">
                        <h2 class="">Product Not Found</h2>
                    </div>
                <?php
                }
                ?>
            </div>
        </div>
    </div>
</div>

<?php
if ($num2 > 0) {
?>
    <div class="col-12 d-flex justify-content-center align-items-center mt-2 mb-3">
        <div class="col-10 d-flex justify-content-end align-items-center">

            <nav aria-label="Page navigation example " class="border-primary">
                <ul class="pagination">
                    <li class="page-item">
                        <a class="page-link" aria-label="Previous">
                            <span aria-hidden="true">&laquo;</span>
                        </a>
                    </li>

                    <?php

                    for ($x = 1; $x < $noOfPages; $x++) {
                        if ($x == $UserPage) {
                    ?>
                            <li class="page-item active"><span class="page-link" onclick="usearsearch(<?php echo ($x) ?>)"><?php echo ($x) ?></span></li>
                        <?php
                        } else {
                        ?>
                            <li class="page-item"><span class="page-link" onclick="usearsearch(<?php echo ($x) ?>)"><?php echo ($x) ?></span></li>

                    <?php
                        }
                    }

                    ?>
                    <li class="page-item">
                        <a class="page-link" aria-label="Next">
                            <span aria-hidden="true">&raquo;</span>
                        </a>
                    </li>
                </ul>
            </nav>

        </div>
    </div>
<?php
}
?>