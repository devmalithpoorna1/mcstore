<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Reset Password</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/animation.css">
    <link rel="stylesheet" href="css/responsive.css">

    <link rel="stylesheet" href="css/framework/bootstrap.min.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <section class="col-12 vh-100 resetpass-sec">
        
        <div class="container-fluid">
            <div class="resetpw-sec-sec-body d-flex flex-column flex-lg-row">
            <img class="col-3 col-lg-4" src="img/sitelogo/MC-removebg.png" alt="">
                <div class="resetpwcard col-8 col-lg-6 card border-secondary">
                    <h1 class="text-center">Reset Password</h1>
                    <hr>
                    <div class="col-12 mb-3 d-flex justify-content-center align-items-center">
                        <div class="col-9">
                            <label for="" class="form-label">New Password</label>
                            <input class="form-control border-secondary" type="password" required placeholder="EX:Abc123@#$" id="AdminNewPw">

                        </div>
                        <div class="col-1 btn  btn-white btn-outline-primary d-flex justify-content-center align-items-center vh-25 mt-4">
                            <span id="adminnewshowto" class="shbtn"><i class="fa-solid fa-eye fa-fade"></i></span>
                        </div>
                    </div>
                    <div class="col-12 mb-3 d-flex justify-content-center align-items-center">
                        <div class="col-9">
                            <label for="" class="form-label">Comfwem Password</label>
                            <input class="form-control border-secondary" type="password" required placeholder="EX:Abc123@#$" id="AdminCompw">

                        </div>
                        <div class="col-1 btn  btn-white btn-outline-primary d-flex justify-content-center align-items-center vh-25 mt-4">
                            <span id="admincomshowto" class="shbtn"><i class="fa-solid fa-eye fa-fade"></i></span>
                        </div>
                    </div>
                    <div class="col-12 mb-3 d-flex justify-content-center align-items-center">
                        <div class="col-10 d-flex flex-column justify-content-start align-items-start">
                            <div class="col-12 col-lg-6 d-flex justify-content-start">
                                <div class="col-12">
                                    <label for="" class="form-label">Verification Code</label>
                                    <input class="form-control border-secondary" type="number" required placeholder="EX:123456" id="adminverifycode">
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="col-12 d-flex justify-content-center align-items-center">
                        <div class="d-none col-10" id="adminresererorr">
                            <div class="alert alert-danger text-center" id="adminreseterorr2"></div>
                        </div>
                    </div>
                    <div class="col-12 d-flex justify-content-center align-items-center mb-3">
                        <button class="btn btn-warning" onclick="adminchangepw();">Change Password</button>
                    </div>

                </div>
            </div>
        </div>
    </section>





    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .resetpass-sec {
            background-image: url('img/background/restpasswordbg.jpg');
            background-repeat: no-repeat;
            background-size: cover;
        }
    </style>

    <script src="js/selresetpw.js"></script>
    <script src="js/script.js"></script>


    <script src="js/framwork/bootstrap.bundle.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>