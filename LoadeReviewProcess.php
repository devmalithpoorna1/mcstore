

<?php
include "connection.php";
$RewProdupage = 1;
if (isset($_GET["RewProdupage"]) && $_GET["RewProdupage"] > 1) {
    $RewProdupage = $_GET["RewProdupage"];
}
$stid = $_POST["stid"];
$rs = Database::search("SELECT * FROM `feedback_details` WHERE `stock_id`='$stid'");
$num = $rs->num_rows;
$rwesultsperPage = 3;
$numofpage = ceil($num / $rwesultsperPage);
$pageresult = ($RewProdupage - 1) * $rwesultsperPage;

$rwrs = Database::search("SELECT * FROM `feedback_details` WHERE `stock_id`='$stid' LIMIT $rwesultsperPage OFFSET $pageresult");
$rwnum = $rwrs->num_rows;
?>
<nav class="mt-3">
    <ul class="pagination justify-content-center" style="cursor: pointer;">


        <li class="page-item ">
            <a class="page-link" aria-label="Previous" <?php if ($RewProdupage < $numofpage) ?> onclick="SingleRiview(<?php echo ($RewProdupage - 1); ?>);" <?php ?>>
                Priviose
            </a>
        </li>
        <?php

        for ($i = 1; $i <= $numofpage; $i++) {
            if ($i == $RewProdupage) {
        ?>


                <li class="page-item active"><a class="page-link" onclick="SingleRiview(<?php echo ($i); ?>)"><?php echo ($i); ?></a>
                </li>
            <?php
            } else {
            ?>
                <li class="page-item"><a class="page-link" onclick="SingleRiview(<?php echo ($i); ?>)"><?php echo ($i); ?></a></li>
            <?php
            }
            ?>

        <?Php
        }
        ?>


        <li class="page-item">
            <a class="page-link" aria-label="Next" <?php if ($RewProdupage < $numofpage){ ?> onclick="SingleRiview(<?php echo ($RewProdupage + 1);} ?>);" ?>
                Next
            </a>
        </li>

    </ul>
</nav>
<?php
for ($x = 0; $x < $rwnum; $x++) {
    $rwdata = $rwrs->fetch_assoc();
?>
    <div class="col-12 flex-column bg-secondary-subtle  border border-2 border-primary rounded-3 p-3">
        <div class="col-12 d-flex align-items-center">
            <img src="<?php echo ($rwdata["userimg"]) ?>" alt="" class="rounded-5 border border-2 border-primary" height="40px">
            <h4 class="mx-2"><?php echo ($rwdata["first_name"] . "&nbsp" . $rwdata["last_name"])  ?></h4>
        </div>
        <!-- <div class="col-12 d-flex">
        <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
        <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
        <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
        <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
        <i class="fa-solid fa-star" style="color: #FFD43B;"></i>

    </div> -->
        <div class="col-10 d-flex align-items-center mt-2">
            <p class="mx-lg-5"><?php echo ($rwdata["comment"]) ?></p>
        </div>

    </div>
    <div class="col-12">
        <hr>
    </div>
<?php
}
?>
