<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Resgister | MC STORE</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/animation.css">
    <link rel="stylesheet" href="css/responsive.css">

    <link rel="stylesheet" href="css/framework/bootstrap.min.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
</head>

<body>

    <section class="sel-si-sec d-flex justify-content-center align-items-center">

        <div class="container-fluid">

            <div class="col-12 d-flex justify-content-center align-items-center">

                <div class="seregcard col-10 d-flex flex-column flex-lg-row  align-items-center animate__bounceOut d-none" id="Selsignbx">
                    <div class="selloimgbx col-10 col-lg-5 d-flex justify-content-center align-items-center">
                        <img src="img/site-img/site-overview-img/sellersignup.png" alt="" class=" col-12" style="border-radius: 15px 0px 0px 15px;">
                    </div>
                    <div class="selrebody col-12 col-lg-7 d-flex flex-column justify-content-center align-items-center p-2">
                        <div class="col-12 d-flex justify-content-center align-items-center mb-3">
                            <h1>Seller Registration</h1>
                        </div>

                        <div class="col-11 mb-1 d-flex flex-column flex-lg-row justify-content-center align-items-center gap-lg-5">
                            <div class="col-12 col-lg-5 mb-1">
                                <label class="form-label" for="">First Name</label>
                                <input type="name" class="form-control border-dark" placeholder="Seller First Name" id="sefname">
                            </div>
                            <div class="col-12 col-lg-5 mb-1">
                                <label class="form-label" for="">Last Name</label>
                                <input type="name" class="form-control border-dark" placeholder="Seller Last Name" id="selname">
                            </div>

                        </div>
                        <div class="col-11 mb-1 d-flex flex-column flex-lg-row justify-content-center align-items-center gap-lg-5">
                            <div class="col-12 col-lg-6 mb-1">
                                <label class="form-label" for="">Emaill Address</label>
                                <input type="email" class="form-control border-dark" placeholder="Seller Email Address" id="seemail">
                            </div>
                            <div class="col-12 col-lg-4 mb-1">
                                <label class="form-label" for="">Mobile Number</label>
                                <input type="number" class="form-control border-dark" placeholder="Seller Mobile Number" id="senumber">
                            </div>

                        </div>
                        <div class="col-11 mb-1 d-flex flex-column flex-lg-row justify-content-center align-items-center gap-lg-5">
                            <div class="col-12 col-lg-4 mb-1 mt-4">
                                <label class="form-label" for="">Password</label>
                                <div class="col-12 d-flex">
                                    <div class="col-9">
                                        <input type="password" class="form-control border-dark" placeholder="Enter your Password" id="sepassword">
                                    </div>
                                    <div class="col-2 card d-flex justify-content-center align-items-center shbtn" id="sellersuppasshow">
                                    <span id="sishowto" class="sisbtn"><i class="fa-solid fa-eye fa-fade"></i></span>
                                    </div>
                                </div>
                                <label class="form-label text-danger" for="">include (A-Z , a-z , 0-9 ,
                                    @,#,$,%,*,&)</label>
                            </div>
                            <div class="col-12 col-lg-3 mb-1">
                                <label class="form-label" for="">Shop Name</label>
                                <input type="text" class="form-control border-dark" placeholder="Shop Name" id="seshopname">
                            </div>
                            <div class="col-12 col-lg-2 mb-1">
                                <label class="form-label" for="">Postal code</label>
                                <input type="number" class="form-control border-dark" id="seposcod">
                            </div>

                        </div>
                        <div class="col-11 mb-4 d-flex flex-column flex-lg-row justify-content-center align-items-center gap-lg-5">
                            <div class="col-12 col-lg-11 mb-1">
                                <label class="form-label" for="">Address</label>
                                <input type="text" class="form-control border-dark" placeholder="Shop Adddress / Home Address" id="seaddress">
                            </div>

                        </div>

                        <div class="col-10 d-none" id="SellSUError">
                            <div class="alert alert-danger text-center" id="SellSUError2"></div>
                        </div>
                        <div class="col-11 mb-1 d-flex flex-column flex-lg-row justify-content-center align-items-center gap-lg-5">
                            <div class="col-12 col-lg-4 mb-1">
                                <button class="btn btn-danger col-12" onclick="selchangeView();">Login</button>
                            </div>
                            <div class="col-12 col-lg-4 mb-1">
                                <button class="btn btn-primary col-12" onclick="SellerSignup();">Submite</button>
                            </div>
                        </div>
                    </div>
                </div>


                <?php
                $seloemail = "";
                $selopass = "";

                if (isset($_COOKIE["seloemail"])) {
                    $seloemail = $_COOKIE["seloemail"];
                }
                if (isset($_COOKIE["selopass"])) {
                    $selopass = $_COOKIE["selopass"];
                }
                ?>
                <div class="seregcard col-10 d-flex flex-column flex-lg-row justify-content-center align-items-center animate__bounceOut" id="Selloginbx">
                    <div class="selloimgbx col-10 col-lg-5 d-flex justify-content-center align-items-center">
                        <img src="img/site-img/site-overview-img/sellerlogin.png" alt="" class=" col-12" style="border-radius: 15px 0px 0px 15px;">
                    </div>
                    <div class="selrebody col-12 col-lg-7 d-flex flex-column justify-content-center align-items-center p-2">
                        <div class="col-12 d-flex justify-content-center align-items-center mb-3">
                            <h1>Seller Login</h1>
                        </div>

                        <div class="col-11 mb-1 d-flex flex-column flex-lg-row justify-content-center align-items-center gap-lg-5">
                            <div class="col-12 col-lg-10 mb-1">
                                <label class="form-label" for="">Email Address</label>
                                <input type="name" class="form-control border-dark" placeholder="Enter Your Emaill Address" id="seloemail" value="<?php echo ($seloemail) ?>">
                            </div>
                        </div>
                        <div class="col-11 mb-1 d-flex flex-column flex-lg-row justify-content-center align-items-center gap-lg-5">
                            <div class="col-12 col-lg-10 mb-1">
                                <label class="form-label" for="">Password</label>
                                <input type="password" class="form-control border-dark" placeholder="Enter Your Password" id="selopass" value="<?php echo ($selopass)  ?>">
                            </div>
                        </div>
                        <div class="col-11 mb-1 d-flex flex-column flex-lg-row justify-content-center align-items-center gap-lg-5">
                            <div class="col-12 col-lg-4 mb-1 ">

                                <input type="checkbox" class="form-check-input" id="seloremb" <?php if (isset($_COOKIE["seloemail"])) {
                                                                                                    echo ("checked");
                                                                                                } ?>>
                                <label class="form-label" for="">Remember Me</label>
                            </div>
                            <div class="col-12 col-lg-3 mb-1 d-flex justify-content-center text-center">
                                <a class="nav-link" data-bs-toggle="modal" data-bs-target="#staticBackdrop" onclick="SellerForgotpassword();">Forgot
                                    Password?</a>
                            </div>
                        </div>
                        <div class="col-12 col-lg-8 d-none" id="SellSIError">
                            <div class="alert alert-danger text-center" id="SellSIError2"></div>
                        </div>
                        <div class="col-11 mb-1 d-flex flex-column flex-column-reverse flex-lg-row justify-content-center align-items-center gap-lg-5">
                            <div class="col-12 col-lg-4 mb-1">
                                <button class="btn btn-danger col-12" onclick="selchangeView();">Resgitration</button>
                            </div>
                            <div class="col-12 col-lg-4 mb-1">
                                <button class="btn btn-primary col-12" onclick="SellerSignin();">Login</button>
                            </div>
                        </div>
                    </div>
                </div> 
            </div>
        </div>
    </section>
    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Forgot Password</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="col-12 mb-3">
                        <label class="form-label" for="">Emaill Address</label>
                        <input type="email" class="form-control border-dark" id="SelForEmaill">
                    </div>
                </div>
                <div class="col-12 d-none" id="SelforError">
                    <div class="alert alert-danger text-center" id="SelforError2"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="SellerForgotpassword();">Send</button>
                </div>
            </div>
        </div>
    </div>
    <script src="js/script.js"></script>
    <script src="js/sellershowpw.js"></script>
    <script src="js/framwork/bootstrap.bundle.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>