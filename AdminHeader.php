<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/animation.css">
    <link rel="stylesheet" href="css/responsive.css">

    <link rel="stylesheet" href="css/framework/bootstrap.min.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

</head>

<body>
    <div class="container">
        <nav class="navbar bg-body-tertiary fixed-top">
            <div class="container-fluid">
                <div class="d-flex justify-content-center align-items-center ">
                    <img class="adhelogo" src="img/sitelogo/MC-removebg.png" alt="">
                    <a class="navbar-brand" style="font-weight: 900; font-size: 1.5em;" href="AdminDashboard.php">MC STORE</a>
                </div>
                <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
                    <div class="offcanvas-header d-flex justify-content-center">

                        <h5 class="offcanvas-title text-center" id="offcanvasNavbarLabel">MC STORE</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                    </div>
                    <div class="d-flex flex-column justify-content-between align-items-center col-12">
                        <div class="offcanvas-body col-12 bg-opacity-50">
                            <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
                                <li class="nav-item mb-3">
                                    <a class="nav-link active bg-primary adheader d-flex justify-content-center text-light" aria-current="page" href="UserManagement.php">User Management</a>
                                </li>
                                <li class="nav-item  mb-3">
                                    <a class="nav-link active bg-primary adheader d-flex justify-content-center text-light" aria-current="page" href="SellerManagement.php">Seller Management</a>
                                </li>

                                <li class="nav-item  mb-3">
                                    <a class="nav-link active bg-primary adheader d-flex justify-content-center text-light" aria-current="page" href="ProductManagement.php">Product Management</a>
                                </li>
                                <li class="nav-item  mb-3">
                                    <a class="nav-link active bg-primary adheader d-flex justify-content-center text-light" aria-current="page" href="ListningProduct.php">Product Listning</a>
                                </li>
                                <li class="nav-item  mb-3">
                                    <a class="nav-link active bg-primary adheader d-flex justify-content-center text-light" aria-current="page" href="StockManagement.php">Stock Management</a>
                                </li>
                                <li class="nav-item  mb-3">
                                    <a class="nav-link active bg-primary adheader d-flex justify-content-center text-light" aria-current="page" href="DeleveryManagement.php">Delevery Management</a>
                                </li>
                                <li class="nav-item  mb-3">
                                    <a class="nav-link active bg-primary adheader d-flex justify-content-center text-light" aria-current="page" href="Report.php">Repots</a>
                                </li>
                                <li class="nav-item  mb-3">
                                    <a class="nav-link active bg-primary adheader d-flex justify-content-center text-light" aria-current="page" href="SellerReport.php">Seller Reports</a>
                                </li>
                                <li class="nav-item  mb-3">
                                    <a href="AdminSignOut.php"> <button class="btn btn-danger w-100"> Sign Out</button></a>
                                </li>

                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    </div>
    <style>
        .adhelogo {
            width: 100px;
        }
    </style>
    <script src="js/script.js"></script>
    <script src="js/showpassword.js"></script>
    <script src="js/framwork/bootstrap.bundle.js"></script>
</body>

</html>