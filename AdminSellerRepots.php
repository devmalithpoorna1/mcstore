<?php include "connection.php"; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sller Reports | MC STORE</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">

    <link rel="stylesheet" href="css/framework/bootstrap.min.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body onload="AllUser(1)">

    <section class="reportsback position-absolute">
        <div class="col-12 d-flex  align-items-center flex-column">
            <div class="col-12 d-flex flex-column justify-content-center align-items-center mt-2">
                <h1 class="ad1title">MC STORE</h1>
                <h2 class="ad2title">Seller Reports</h2>
            </div>

            <div class="col-12 d-flex flex-lg-row flex-column    align-items-center" style="min-height: 80vh;">
                <div class="col-11 col-lg-2 p-1 userreportbtn">
                    <div class="col-12 d-flex flex-column justify-content-around gap-2">
                        <button class="btn btn-outline-dark w-100 p-lg-3" onclick="SellerReportsPdf();"><i class="fa-solid fa-file-pdf fa-xl"></i>Save From PDF</button>
                        <button class="btn btn-danger w-100 p-lg-3" onclick="history.back();"><i class="fa-solid fa-right-from-bracket fa-flip-horizontal fa-xl"></i>Back</button>
                    </div>
                </div>
                <div class="col-10 d-flex justify-content-center">
                    <div class="col-12 d-flex  align-items-center flex-column gap-2" style="min-height: 80vh;">
                        <div class="col-12 col-lg-11 d-flex flex-column flex-lg-row justify-content-end gap-2">
                            <button class="btn btn-outline-primary w-100" name="" id="AdminAllSellerReports" onclick="SellerRepotsList();">All Seller</button>
                            <button class="btn btn-outline-success w-100" id="ActivSeller" onclick="AdminAciveSellerLoade();">Active Seller</button>
                            <button class="btn btn-outline-danger w-100" id="InnactiveSeller" onclick="AdminDeactiveSellerLoade();">Banded Seller</button>
                        </div>
                        <div class="col-11 p-2 d-flex justify-content-center align-items-center table-responsive overflow-y-scroll">
                            <div class="col-12" id="SellerReports">

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="js/script.js"></script>
    <script src="js/framwork/bootstrap.bundle.js"></script>

   
</body>

</html>