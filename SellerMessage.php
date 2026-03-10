<?php
session_start();
include "connection.php";
if (!isset($_SESSION['seller'])) {
    $selid = $_SESSION['seller']["seller_id"];
    header("location: SellerSignin.php");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="wrapper user-wrapper">
        <section class="users">
            <header>
                <div class="content">
                    <?php
                    $rs = Database::search("SELECT * FROM `seller` WHERE `seller_id` = '$selid'");
                    if ($rs->num_rows > 0) {
                        $row = $rs->fetch_assoc();
                    }
                    ?>
                    <img src="<?php echo $row['shop_img']; ?>" alt="">
                    <div class="details">
                        <span><?php echo $row['first_name'] . " " . $row['lastname'] ?></span>
                        <p><?php echo $row['status']; ?></p>
                    </div>
                </div>
                <a href="php/logout.php?logout_id=<?php echo $row['seller_id']; ?>" class="logout">Logout</a>
            </header>
            <div class="search">
                <span class="text">Select an user to start chat</span>
                <input type="text" placeholder="Enter name to search...">
                <button><i class="fas fa-search"></i></button>
            </div>
            <div class="users-list">

            </div>
        </section>
    </div>

    <script src="js/script.js"></script>

</body>

</html>