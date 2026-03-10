<div class="col-12 d-flex justify-content-center align-items-center">

    <div class="col-11 d-flex justify-content-center align-items-center">
        <div class="col-12 d-flex justify-content-center align-items-center">
            <div class="row col-12 gap-2 justify-content-center align-items-center">

                <?php
                include "connection.php";
                session_start();
                if (isset($_SESSION["user"])) {
                    $_SESSION["user"]["id"];
                    $PersFolloList = 1;
                    if (isset($_GET["PersFolloList"]) && $_GET["PersFolloList"] > 1) {
                        $PersFolloList = $_GET["PersFolloList"];
                    }

                    $rs = Database::search("SELECT * FROM `follow_list`");
                    $num = $rs->num_rows;
                    $FalloProduc = 50;
                    $numofpage = ceil($num / $FalloProduc);
                    $pageresult = ($PersFolloList - 1) * $FalloProduc;

                    $rs = Database::search("SELECT * FROM  `follow_list` ORDER BY `follow_list`.`follow_id` LIMIT $FalloProduc OFFSET $pageresult");

                    $num = $rs->num_rows;
                    if ($num > 0) {
                    for ($x = 0; $x < $num; $x++) {
                        $row = $rs->fetch_assoc();
                ?>
                        <div class="col-12 col-lg-5 d-flex justify-content-center align-items-center followliscard p-2 border border-2 border-secondary rounded-2">
                            <div class="col-12 d-flex justify-content-center align-items-center gap-2">
                                <div class="col-1 d-none">
                                    <input type="text" class="" id="persFollSel" value="<?php echo ($row["seller_id"])  ?>">
                                </div>
                                <a class="col-1 d-flex justify-content-center align-items-center" href="SingleSellerProduct.php?SelleProduct=<?php echo ($row["seller_id"]); ?>">
                                    <img src="<?php echo ($row["shop_img"])  ?>" alt="" class="col-12" style="border-radius: 100px;">
                                </a>
                                <div class="col-6 d-flex justify-content-center align-items-center">
                                    <h3 class=""><?php echo ($row["shop_name"])  ?></h3>
                                </div>
                                <div class="col-4 d-flex">
                                    <button class="btn btn-danger col-12" onclick="PersanalSelllerUnfoll(<?php echo ($_SESSION['user']['id']) ?>)"> <i class="fa-solid fa-trash-can"></i> UnFollow</button>
                                </div>
                            </div>
                        </div>

                <?php
                    }
                } else {
                    ?>
                    <div class="col-12 d-flex justify-content-center align-items-center flex-column">
                        <div class="col-12 d-flex justify-content-center align-items-center">
                        <i class="fa-solid fa-user-plus" style="font-size: 5em;"></i>
                        </div>
                       <div class="col-12 d-flex justify-content-center align-items-center mt-3">
                       <h2 class="fw-bold fs-3">You have not followed any sellersd</h2>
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
if ($num > 0) {

?>
    <div class="col-12 d-flex justify-content-center align-items-center">
        <div class="col-10 d-flex justify-content-end align-items-center">

            <nav aria-label="Page navigation example">
                <ul class="pagination">
                    <li class="page-item">
                        <a class="page-link" aria-label="Previous" <?php if ($PersFolloList < $numofpage) { ?> onclick="PersFolloList(<?php echo ($PersFolloList - 1);
                                                                                                                                    } ?>);" ?>
                            <span aria-hidden="true">&laquo;</span>
                        </a>
                    </li>

                    <?php

                    for ($x = 1; $x <= $numofpage; $x++) {
                        if ($x == $PersFolloList) {
                    ?>
                            <li class="page-item active">
                                <span class="page-link" onclick="PersFolloList(<?php echo ($x); ?>)"><?php echo ($x); ?></span>
                            </li>
                        <?php
                        } else {
                        ?>
                            <li class="page-item">
                                <span class="page-link" onclick="PersFolloList(<?php echo ($x); ?>)"> <?php echo ($x); ?></span>
                            </li>
                    <?php
                        }
                    }
                    ?>
                    <li class="page-item">
                        <a class="page-link" aria-label="Next" <?php if ($PersFolloList < $numofpage) { ?> onclick="PersFolloList(<?php echo ($PersFolloList + 1);
                                                                                                                                } ?>);" ?>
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
<?php
 } else {
    header("Location:Signin.php");
}
