<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MC Store | Admin</title>
    <link rel="stylesheet" href="css/style.css">

    <link rel="stylesheet" href="css/framework/bootstrap.min.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
</head>

<body>

    <section class="admin-sign-sec d-flex justify-content-center align-items-center">

        <div class="col-12 d-flex justify-content-center align-items-center">
            <div class="col-11 col-lg-7 d-flex justify-content-center align-items-center adminsi-card">
                <div class="col-12 d-flex flex-column flex-lg-row justify-content-center align-items-center">
                    <div class="col-10 col-lg-6 d-flex justify-content-center align-items-center">
                        <img src="img/site-img/site-overview-img/admin-card.jpg" alt="" class="col-12 admin-img">
                    </div>
                    <div class="col-10 col-lg-6 d-flex justify-content-center align-items-center p-2">
                        <div class="col-12 d-flex justify-content-center align-items-center flex-column">
                            <div class="col-12 d-flex justify-content-center align-items-center mb-2">
                                <h2 class="fw-bold fs-2">Admin Signin</h2>
                            </div>
                            <div class="col-12 mb-2">
                                <label for="" class="form-label fw-bold">Email Address</label>
                                <input type="email" class="form-control border border-2 border-primary" id="AdEmail" placeholder="Please Enter Your Email Address">
                            </div>
                            <div class="input-group mb-2 col-12  border border-2 border-primary">
                                <input type="password" class="form-control" placeholder="Please Enter Password" id="AdPassword">
                                <span class="input-group-text" id="adpwshoto"><i class="fa-solid fa-eye" style="cursor: pointer;"></i></span>
                            </div>
                            <div class="col-12 mb-2 d-flex justify-content-end ">
                                <a class="text-decoration-none text-light adfor" data-bs-toggle="modal" data-bs-target="#adminforgot">Forgot Password?</a>
                            </div>
                            <div class="col-10 mb-2 d-none" id="AdminError">
                                <div class="col-12 alert alert-danger text-center" id="AdminError2">
                                </div>
                            </div>
                            <div class="col-10 mb-2 ">
                                <button class="btn btn-primary fw-bold col-12" onclick="AdminLogin();">Signin</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>
    <!-- Modal -->
    <div class="modal fade" id="adminforgot" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Forgot Password</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="col-12 mb-3">
                        <label for="" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="ForAdminEmaill" placeholder="Please Enter Yout Email Address">
                    </div>
                    <div class="col-12 d-none" id="AdforErorr">
                        <div class="alert alert-danger" id="AdforErorr2"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="AdminForgotpassword();">Forgot</button>
                </div>
            </div>
        </div>
    </div>
    <style>
        .admin-sign-sec {
            background-image: url("img/background/adminsigninbg.jpg");
            background-repeat: no-repeat;
            background-size: cover;
        }
    </style>
    <script src="js/script.js"></script>
    <script src="js/adminpwshow.js"></script>
    <script src="js/framwork/bootstrap.bundle.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>