

<div class="col-12 adanssearchbody justify-content-center align-content-center">
    <div class="col-12 mb-1 d-flex justify-content-center align-items-center">
        <h4 class="fw-bold text-secondary">Advance Search</h4>
    </div>
    <div class="row col-12 d-flex  flex-lg-row justify-content-center align-items-center p-1 gap-2">
        <div class="col-5 col-lg-2 d-flex justify-content-center align-items-center mb-2">
            <select name="" id="AdCater" class="form-select border-primary">
                <option value="0">Select Category</option>
                <?php
                $rs = Database::search("SELECT * FROM `category`");
                $num = $rs->num_rows;
                for ($x = 0; $x < $num; $x++) {
                    $d = $rs->fetch_assoc();
                ?>
                    <option value="<?php echo ($d["cat_id"]); ?>"><?php echo ($d["cat_name"]); ?></option>

                <?php
                }
                ?>

            </select>
        </div>
        <div class="col-5 col-lg-2 d-flex justify-content-center align-items-center mb-2">
            <select name="" id="AdBra" class="form-select border-primary">
                <option value="0">Select Brand</option>
                <?php
                $rs = Database::search("SELECT * FROM `brand`");
                $num = $rs->num_rows;
                for ($x = 0; $x < $num; $x++) {
                    $d = $rs->fetch_assoc();
                ?>
                    <option value="<?php echo ($d["brand_id"]); ?>"><?php echo ($d["brand_name"]); ?></option>

                <?php
                }
                ?>

            </select>
        </div>
        <div class="col-5 col-lg-2 d-flex justify-content-center align-items-center mb-2">
            <select name="" id="AdCol" class="form-select border-primary">
                <option value="0">Select Color</option>
                <?php
                $rs = Database::search("SELECT * FROM `color`");
                $num = $rs->num_rows;
                for ($x = 0; $x < $num; $x++) {
                    $d = $rs->fetch_assoc();
                ?>
                    <option value="<?php echo ($d["color_id"]); ?>"><?php echo ($d["color_name"]); ?></option>

                <?php
                }
                ?>

            </select>
        </div>
        <div class="col-5 col-lg-2 d-flex justify-content-center align-items-center mb-2">
            <select name="" id="Adsiz" class="form-select border-primary">
                <option value="0">Select Size</option>
                <?php
                $rs = Database::search("SELECT * FROM `size`");
                $num = $rs->num_rows;
                for ($x = 0; $x < $num; $x++) {
                    $d = $rs->fetch_assoc();
                ?>
                    <option value="<?php echo ($d["size_id"]); ?>"><?php echo ($d["size_name"]); ?></option>

                <?php
                }
                ?>

            </select>
        </div>
        <div class="col-10 col-lg-2 d-flex justify-content-center align-items-center mb-2">
            <select name="" id="AdVers" class="form-select border-primary">
                <option value="0">Select Version</option>
                <?php
                $rs = Database::search("SELECT * FROM `version`");
                $num = $rs->num_rows;
                for ($x = 0; $x < $num; $x++) {
                    $d = $rs->fetch_assoc();
                ?>
                    <option value="<?php echo ($d["vers_id"]); ?>"><?php echo ($d["ver_name"]); ?></option>

                <?php
                }
                ?>

            </select>
        </div>

    </div>

    <div class=" row col-12 d-flex flex-lg-row justify-content-center align-items-center gap-2 ">
        <div class="col-5 col-lg-2">
            <input type="number" class="form-control border-primary" id="AdMnP" placeholder="Min Price">
        </div>
        <div class="col-5 col-lg-2">
            <input type="number" class="form-control border-primary" id="AdMaxP" placeholder="Max Price">
        </div>
        <div class="col-10 col-lg-2">
            <button class="btn btn-outline-primary col-12 fw-bold" onclick="filterProd();">Search</button>
        </div>
    </div>
</div>