<?php
include "connection.php";
session_start();
if (isset($_SESSION["user"])) {
    $userid = $_SESSION["user"]["id"];
    $OrderHis = 1;
    if (isset($_GET["OrderHis"]) && $_GET["OrderHis"] > 1) {
        $OrderHis = $_GET["OrderHis"];
    }

    $rs = Database::search("SELECT * FROM `stock_details`");
    $num = $rs->num_rows;
    $HisRsPerPage = 8;
    $numofpage = ceil($num / $HisRsPerPage);
    $pageresult = ($OrderHis - 1) * $HisRsPerPage;

    $rs3 = Database::search("SELECT * FROM `order_details`WHERE `user_id`='$userid' LIMIT $HisRsPerPage OFFSET $pageresult");


    $num3 = $rs3->num_rows;
    for ($x = 0; $x < $num3; $x++) {
        $row = $rs3->fetch_assoc();
?>
        <div class="col-12 bg-light border border-2 border-primary d-flex flex-column justify-content-center align-items-center gap-1 rounded-3 orderhiscard">

            <div class="col-12 d-flex justify-content-around align-items-center">
                <a href="UserInvoice.php?inproducts=<?php echo $row["ohistoryid"]; ?>" class="col-2 d-flex justify-content-center align-items-center">
                    <img src="<?php echo ($row["prodimg"]) ?>" alt="" class="orderhisimg">
                </a>
                <div class="col-3 col-lg-2 d-flex justify-content-between align-items-center flex-column">
                    <div class="col-12">
                        <h4 class="fw-bold text-primary  d-none d-lg-block"><?php echo ($row["name"]) ?></h4>
                        <h6 class="fw-bold text-primary d-block d-lg-none"><?php echo ($row["name"]) ?></h6>
                    </div>
                    <div class="col-12  d-none d-lg-block">
                        <h6 class="fw-bold text-secondary"><?php echo ($row["shop_name"]) ?></h6>
                    </div>
                    <div class="col-12">
                        <h6 class="fw-bold text-danger"><?php echo ($row["price"]) ?></h6>
                    </div>
                </div>
                <div class="col-1 d-flex justify-content-between align-items-center flex-column">
                    <span class="col-12 d-flex justify-content-center align-items-center">
                        <h6 class="fw-bold text-primary d-none d-lg-block">Quantitys</h6>
                        <h6 class="fw-bold text-primary d-block d-lg-none">Qty</h6>
                    </span>
                    <span class="col-12 d-flex justify-content-center align-items-center">
                        <h6 class="fw-bold text-secondary"><?php echo ($row["qty"]) ?></h6>
                    </span>
                    <span class="col-12 d-flex justify-content-center align-items-center">
                        <h6 class="fw-bold text-danger d-none d-lg-inline">Total Amount</h6>
                        <h6 class="fw-bold text-danger d-block d-lg-none">Total </h6>
                    </span>
                    <span class="col-12 d-flex justify-content-center align-items-center">
                        <h6 class="fw-bold text-secondary"><?php echo ($row["amount"]) ?></h6>
                    </span>
                </div>
                <div class="col-3 d-flex justify-content-between align-items-center flex-column d-none d-lg-block">
                    <?php
                    if ($row["dele_status"] == '1') {
                    ?>
                        <div class="col-12 d-flex justify-content-end align-items-center ">
                            <span class="col-5 d-flex justify-content-center align-items-center border border-warning rounded-5">
                            <button type="button" class="btn btn-success col-12 rounded-5" disabled>Delivered</button>
                            </span>
                        </div>
                    <?php
                    } else {
                    ?>
                        <div class="col-12 d-flex justify-content-end align-items-center">
                            <span class="col-5 d-flex justify-content-center align-items-center border border-secondary rounded-5">
                            <button type="button" class="btn btn-outline-secondary col-12 rounded-5" onclick="ChangeDeleStatus(<?php echo ($row['oitemsid']); ?> ,1);">confirm Order</button>
                            </span>
                        </div>
                    <?php
                    }
                    ?>
                    <span class="col-12 d-flex justify-content-center align-items-center">
                        <h6 class="fw-bold text-primary">Date</h6>
                    </span>
                    <span class="col-12 d-flex justify-content-center align-items-center">
                        <h6 class="fw-bold text-secondary"><?php echo ($row["order_date"]) ?></h6>
                    </span>
                </div>
            </div>
            <div class="col-10 d-flex justify-content-center align-items-center flex-column flex-lg-row">
                <?php

                if ($row["dele_status"] == '1') {
                ?>
                    <div class="col-12 d-flex justify-content-end align-items-center d-lg-none">
                        <span class="col-12 d-flex justify-content-center align-items-center bg-success border border-warning rounded-5">
                            <h6 class="fw-bold text-light">Delivered</h6>
                        </span>
                    </div>
                <?php
                } else {
                ?>
                    <div class="col-12 d-flex justify-content-end align-items-center d-lg-none">
                        <span class="col-12 d-flex justify-content-center align-items-center bg-secondary border border-dark border-2 rounded-5">
                            <button class="fw-bold text-light btn btn-outline-secondary" onclick="ChangeDeleStatus(<?php echo ($row['oitemsid']); ?> ,1);">confirm Order</button>
                        </span>
                    </div>
                <?php
                }
                ?>
                <div class="col-12 col-lg-6 d-flex  justify-content-center justify-content-lg-start align-items-center">
                    <span class=" d-flex justify-content-center align-items-center">
                        <h6 class="fw-bold text-primary  d-block d-lg-none">Date</h6>
                    </span>
                    <span class=" d-flex justify-content-center align-items-center">
                        <h6 class="fw-bold text-secondary d-block d-lg-none"><?php echo ($row["order_date"]) ?></h6>
                    </span>
                </div>
                <div class="col-12 col-lg-6 d-flex justify-content-center justify-content-lg-end align-items-center">
                    <h6 class="fw-bold text-success ">Order Id :</h6>
                    <h6 class="text-success"> <?php echo ($row["order_id"]) ?></h6>
                </div>
            </div>
        </div>
    <?php
    }
    ?>
<?php
} else {
    header("Location:signin.php");
}
?>
<nav class="mt-3">
    <ul class="pagination justify-content-center" style="cursor: pointer;">


        <li class="page-item ">
            <a class="page-link" aria-label="Next" <?php if ($OrderHis < $numofpage) { ?> onclick="UseHisProLoa(<?php echo ($OrderHis - 1);
                                                                                                            } ?>);" ?>
                Priviose
            </a>
        </li>
        <?php

        for ($i = 1; $i <= $numofpage; $i++) {
            if ($i == $OrderHis) {
        ?>


                <li class="page-item active"><a class="page-link" onclick="UseHisProLoa(<?php echo ($i); ?>)"><?php echo ($i); ?></a>
                </li>
            <?php
            } else {
            ?>
                <li class="page-item"><a class="page-link" onclick="UseHisProLoa(<?php echo ($i); ?>)"><?php echo ($i); ?></a></li>
            <?php
            }
            ?>
        <?Php

        }
        ?>


        <li class="page-item">
            <a class="page-link" aria-label="Next" <?php if ($OrderHis < $numofpage) { ?> onclick="UseHisProLoa(<?php echo ($OrderHis + 1);
                                                                                                            } ?>);" ?>
                Next
            </a>
        </li>

    </ul>
</nav>