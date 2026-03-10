<?php

include "connection.php";
include "AdvanceSearch.php";
$usearsearch = $_GET["usearsearch"];
?>
<div class="col-12 d-flex justify-content-center align-items-center">
    <div class="col-10 d-flex justify-content-start align-items-center">
        <h2 class="text-dark">Search Result <?php echo ($usearsearch); ?></h2>
    </div>
</div>
<div class="searchproductloade col-12 d-flex justify-content-center align-items-center p-1 mt-1">
    <div class="col-11 usesearprod d-flex justify-content-center align-items-center p-2">

        <div class="col-12 d-flex justify-content-center align-items-center">
            <div class="row col-12 d-flex justify-content-center align-items-center gap-2 mt-2">
                <?php



                $UserPage = 1;
                if (isset($_GET["UserPage"]) && $_GET["UserPage"]) {
                    $UserPage = $_GET["UserPage"];
                }



                $request = Database::search("SELECT * FROM `stock_product_details`WHERE `name` LIKE '%$usearsearch%' AND `status`='1' AND `admin_status`='1'");
                $num = $request->num_rows;


                $UserSearchResultPage = 50;
                $NumOfPage = ceil($num / $UserSearchResultPage);
                $UserPageResult = ($UserPage - 1) * $UserSearchResultPage;

                $rs2 = Database::search("SELECT * FROM `stock_product_details`WHERE `name` LIKE '%$usearsearch%' AND `status`='1' AND `admin_status`='1' LIMIT $UserSearchResultPage OFFSET $UserPageResult");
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
                                    <h5 class="text-start text-danger">RS:
                                        <?php echo ($row["price"]) ?>
                                    </h5>
                                </div>
                            </div>
                        </a>


                    <?php
                    }
                } else {
                    ?>
                    <div class="col-12 d-flex justify-content-center align-items-center">
                        <div class="col-10 d-flex justify-content-center align-items-center">
                            <div class="col-12 d-flex flex-column justify-content-center align-items-center">
                                <img src="img/site-img/sitesecimg/searchempty.png" alt="" class="col-12" style="width: 250px;">
                                <h1 class="text-danger fw-bold searchh1">Product Not Found</h1>
                            </div>
                        </div>
                        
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

                    for ($x = 1; $x < $NumOfPage; $x++) {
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