<table class="table table-striped">
    <thead>
        <tr>
            <th>#</th>
            <th>Shop Name</th>
            <th>Seller Emali</th>
            <th>User Name</th>
            <th>User Email</th>
            <th>User Moble</th>
            <th>Reason</th>
            <th>img</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
        include "connection.php";
        $Resellerpage = 1;
        if (isset($_GET["Resellerpage"]) && $_GET["Resellerpage"] > 1) {
            $Resellerpage = $_GET["Resellerpage"];
        }

        $rs = Database::search("SELECT * FROM `reports_details`");
        $num = $rs->num_rows;
        $resellerresultsperPage = 9;
        $numofpage = ceil($num / $resellerresultsperPage);
        $pageresult = ($Resellerpage - 1) * $resellerresultsperPage;

        $rs3 = Database::search("SELECT * FROM `reports_details`  LIMIT $resellerresultsperPage OFFSET $pageresult");


        $num3 = $rs3->num_rows;
        for ($x = 0; $x < $num3; $x++) {
            $row = $rs3->fetch_assoc();
        ?>
            <tr>
                <td><?php echo ($row["re_id"]); ?></td>
                <td><?php echo ($row["shop_name"]); ?></td>
                <td><?php echo ($row["selemail"]); ?></td>
                <td><?php echo ($row["first_name"] . "" . $row["last_name"]); ?></td>
                <td><?php echo ($row["email"]); ?></td>
                <td><?php echo ($row["mobile"]); ?></td>
                <td><?php echo ($row["reason"]); ?></td>
                <td style="cursor: pointer;"><img id="reimg-re_id" src="<?php echo ($row["re_img"]); ?>" alt="" height="40px" onclick="sellerimgiew(<?php echo ($row['re_id']); ?>)"></td>
                <td> <button class="btn btn-danger w-100" onclick="DeleteResel(<?php echo ($row['sellerid']); ?>)">Unband</button> </td>
            </tr>
        <?php
        }
        ?>
    </tbody>
</table>
<div class="modal fade" id="Rseimg" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="staticBackdropLabel">Reports</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

                <div class="col-12 d-flex justify-content-center align-items-center flex-column" id="imgarea">

                </div>
            </div>
        </div>
    </div>
</div>
<nav class="mt-3">
    <ul class="pagination justify-content-center" style="cursor: pointer;">


        <li class="page-item ">
            <a class="page-link" aria-label="Previous" <?php if ($Resellerpage < $numofpage) ?> onclick="LoadeReSelle(<?php echo ($Resellerpage - 1); ?>);" <?php ?>>
                Priviose
            </a>
        </li>
        <?php

        for ($i = 1; $i <= $numofpage; $i++) {
            if ($i == $Resellerpage) {
        ?>


                <li class="page-item active"><a class="page-link" onclick="LoadeReSelle(<?php echo ($i); ?>)"><?php echo ($i); ?></a>
                </li>
            <?php
            } else {
            ?>
                <li class="page-item"><a class="page-link" onclick="LoadeReSelle(<?php echo ($i); ?>)"><?php echo ($i); ?></a></li>
            <?php
            }
            ?>

        <?Php
        }
        ?>


        <li class="page-item">
            <a class="page-link" aria-label="Next" <?php if ($Resellerpage < $numofpage) ?> onclick="LoadeReSelle(<?php echo ($Resellerpage + 1); ?>);" ?>
                Next
            </a>
        </li>

    </ul>
</nav>