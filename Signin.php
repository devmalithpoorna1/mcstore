<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MC | REGISTER</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/animation.css">
    <link rel="stylesheet" href="css/responsive.css">

    <link rel="stylesheet" href="css/framework/bootstrap.min.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
</head>

<body>

    <section class="body-anime col-12">

        <!-- center -->

        <div class="body-ani-1"></div>
        <div class="body-ani-2"></div>
        <div class="body-ani-3"></div>
        <div class="body-ani-4"></div>
        <div class="body-ani-5"></div>
        <div class="body-ani-6"></div>
        <div class="body-ani-7"></div>
        <div class="body-ani-8"></div>
        <div class="body-ani-9"></div>
        <div class="body-img">
            <img src="img/sitelogo/MC-removebg.png" alt="" class="img-si">
        </div>


        <div class="so-op-body col-12">


            <section class="inup-main-body vh-100">
                <div class="siup-title col-12   d-flex justify-content-center align-items-center">
                    <span class="siup-ti-span fa-beat-fade">MC Store</span>
                </div>
                <div class="container">

                    <div class="inupsec-body col-12 vh-100 d-flex flex-column justify-content-around align-items-center">
                        <div class="col-12 d-flex justify-content-center align-items-center">
                            <div class=""></div>
                        </div>
                        <div class="siin-body col-9 d-flex flex-column flex-lg-row justify-content-center align-items-center animate__fadeIn" id="SignInBox">
                            <div class="siin-img-body col-12 col-lg-6 d-flex justify-content-center align-items-center">
                                <img src="img/site-img/login.png" alt="" class="in-img col-8">
                            </div>
                            <div class="siin-form-body col-10 col-lg-8 d-flex flex-column justify-content-center justify-content-lg-start align-items-lg-start align-items-center">
                                <div class="siin-ti text-center col-10">
                                    <h3 class="siin-h3">Sign In</h3>
                                </div>
                                <?php
                                $email = "";
                                $password = "";

                                if (isset($_COOKIE["Email"])) {
                                    $email = $_COOKIE["Email"];
                                }
                                if (isset($_COOKIE["Password"])) {
                                    $password = $_COOKIE["Password"];
                                }
                                ?>
                                <div class="col-10 mb-3">
                                    <label class="form-label si-la" for="">Email Address</label>
                                    <input id="Email" type="email" class="form-control" required value="<?php echo ($email) ?>" placeholder="Enter Your Email Address">
                                </div>
                                <div class="col-10 d-flex justify-content-center">
                                    <div class="col-12 mb-3 ">
                                        <label class="form-label si-la" for="">Password</label>
                                        <div class="col-10 d-flex">
                                            <div class="col-12">
                                                <input id="Password" type="password" class="form-control" required value="<?php echo ($password)  ?>" placeholder="Enter Your Password">
                                            </div>
                                            <div class="col-2 d-flex justify-content-center align-items-center card shbtn">
                                                <span id="sishowto" class="sisbtn"><i class="fa-solid fa-eye fa-fade"></i></span>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="col-10 mb-3 d-flex flex-column flex-lg-row">
                                    <div class="col-12 col-lg-5 mb-3">
                                        <input id="Remember" class="form-check-input" type="checkbox" required <?php if (isset($_COOKIE["Email"])) { echo ("checked");} ?>>
                                        <label class="form-check-labe si-lal" for="">Remember me</label>
                                    </div>
                                    <div class="col-12 col-lg-5 mb-3 d-flex justify-content-center justify-content-lg-end">
                                        <a data-bs-toggle="modal" data-bs-target="#exampleModal" data-bs-whatever="@mdo" class="link-dark text-decoration-none forgot">Forgot Password?</a>
                                    </div>
                                </div>
                                <div id="SignInError" class="d-none col-10 ">
                                    <div class="alert alert-danger text-center " id="SignInError2"></div>
                                </div>
                                <div class="col-10 mb-3 d-flex flex-column flex-column-reverse flex-lg-row justify-content-center align-items-center gap-4">

                                    <div class="col-10 col-lg-4">
                                        <button class="btn btn-primary col-12" onclick="userchangeView();">Sign Up</button>
                                    </div>
                                    <div class="col-10 col-lg-4">
                                        <button class="btn btn-success col-12" onclick="signin();">Sign In</button>

                                    </div>

                                </div>
                            </div>
                        </div>


                        <div class="siin-body col-10 d-flex flex-column flex-lg-row justify-content-center align-items-center d-none animate__fadeIn" id="SignUpBox">
                            <div class="siin-img-body col-12 col-lg-6 d-flex justify-content-center align-items-center">
                                <img src="img/site-img/register.png" alt="" class="in-img col-9">
                            </div>
                            <div class="siin-form-body col-10 col-lg-8 d-flex flex-column justify-content-center justify-content-lg-start align-items-lg-start align-items-center">
                                <div class="siin-ti text-center col-10">
                                    <h3 class="siin-h3">Sign Up</h3>
                                </div>
                                <div class="row col-10">
                                    <div class="col-12 col-lg-6 mb-3">
                                        <label class="form-label si-la" for="">First Name</label>
                                        <input type="text" class="form-control" required id="firstname" placeholder="Enter Your First Name">
                                    </div>
                                    <div class="col-12 col-lg-6 mb-3">
                                        <label class="form-label si-la" for="">Last Name</label>
                                        <input type="text" class="form-control" required id="lastname" placeholder="Enter Your Last Name">
                                    </div>
                                </div>
                                <div class="col-10 mb-3">
                                    <label class="form-label si-la" for="">Mobile Number</label>
                                    <input type="number" class="form-control" required id="mobile" placeholder="Enter Your Mobile Number">
                                </div>
                                <div class="col-10 mb-3">
                                    <label class="form-label si-la" for="">Email Address</label>
                                    <input type="email" class="form-control" required id="email" placeholder="Enter Your Email Address">
                                </div>
                                <div class="col-10 d-flex flex-column passs">
                                    <div class="col-10 d-flex justify-content-center">
                                        <div class="col-12 mb-3">
                                            <label class="form-label si-la" for="">Password</label>
                                            <div class="col-12 d-flex">
                                                <div class="col-12">
                                                    <input type="password" class="form-control" required id="password" placeholder="Enter Your Password" onkeyup="checkpassword(this.value)">
                                                </div>
                                                <div class="col-2 d-flex justify-content-center align-items-center card shbtn">
                                                    <span id="showto" class="shbtn"><i class="fa-solid fa-eye fa-fade"></i></span>
                                                </div>
                                            </div>
                                        </div>

                                    </div>


                                    <div class="validation col-12 mb-3">
                                        <ul class="siup-ul">
                                            <li class="siup-li" id="Lower">At Least One lowercase Charactor</li>
                                            <li class="siup-li" id="higher">At Least One Uppercase Charactor</li>
                                            <li class="siup-li" id="pnumber">At Least One Number</li>
                                            <li class="siup-li" id="special">At Least One spacial charactor</li>
                                            <li class="siup-li" id="chara">At Least 8 charactors</li>
                                        </ul>
                                    </div>
                                </div>
                                <div id="SignupError" class="d-none col-10">
                                    <div class="alert alert-danger text-center" id="SignupError2"></div>
                                </div>
                                <div class="col-10 mb-3 d-flex flex-column-reverse flex-lg-row justify-content-center align-items-center gap-4">
                                    <div class="col-10 col-lg-4">
                                        <button class="btn btn-danger col-12" onclick="userchangeView();">Sign In</button>

                                    </div>
                                    <div class="col-10 col-lg-4">
                                        <button class="btn btn-primary col-12" onclick="Signup();">Sign Up</button>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
                </div>
            </section>


        </div>
    </section>

    <!-- forget -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content for-model">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Forgot Password</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="recipient-name" class="col-form-label">Email Address</label>
                        <input id="forEmail" type="email" class="form-control" placeholder="Enter Your Valide Email Address">
                    </div>
                </div>
                <div id="ForgotError" class="d-none col-12 ">
                    <div class="alert alert-warning text-danger text-center" id="ForgotError2"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="Forgotpassword();">Send</button>
                </div>
            </div>
        </div>
    </div>
    <script src="js/script.js"></script>
    <script src="js/change.js"></script>

    <script src="js/framwork/bootstrap.bundle.js"></script>
</body>

</html>