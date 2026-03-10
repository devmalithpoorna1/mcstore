<?php
include "connection.php";
session_start();
if (isset($_SESSION["user"])) {
    $_SESSION["user"]["id"];
?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Following | MC STORE</title>

        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="css/responsive.css">
        <link rel="stylesheet" href="css/framework/bootstrap.min.css">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    </head>

    <body onload="PersFolloList(1)">

        <?php include "header.php" ?>



        <section class="followinmainsec">
            <div class="follselsecsecbody">
                <div class="col-12 d-flex justify-content-center align-items-center flex-column mb-2">
                    <div class="col-12 d-flex justify-content-center align-items-center mb-2" style="margin-top: 110px;">
                        <h3 class="">Your Following List</h3>
                    </div>

                    <div class="col-12 d-flex justify-content-center align-items-center flex-column mt-2" id="userfollowloade">

               

                        <!-- <div class="col-12 d-flex justify-content-center align-items-center">

                            <div class="col-11 d-flex justify-content-center align-items-center">
                                <div class="col-12 d-flex justify-content-center align-items-center">
                                    <div class="row col-12 gap-2 justify-content-center align-items-center">


                                    </div>
                                </div>
                            </div>
                        </div> -->




                    </div>
                </div>
            </div>
        </section>


        <?php include "footer.php" ?>



        <script src="js/script.js"></script>
        <script src="js/framwork/bootstrap.bundle.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </body>

    </html>
<?php
} else {
    header("Location:Signin.php");
}
?>