function userchangeView() {
  var SignInBox = document.getElementById("SignInBox");
  var SignUpBox = document.getElementById("SignUpBox");

  SignInBox.classList.toggle("d-none");
  SignUpBox.classList.toggle("d-none");
}

function Signup() {
  var fname = document.getElementById("firstname");
  var lname = document.getElementById("lastname");
  var mobile = document.getElementById("mobile");
  var email = document.getElementById("email");
  var password = document.getElementById("password");

  var form = new FormData();
  form.append("firstname", fname.value);
  form.append("lastname", lname.value);
  form.append("mobile", mobile.value);
  form.append("email", email.value);
  form.append("password", password.value);

  var Request = new XMLHttpRequest();
  Request.onreadystatechange = function () {
    if (Request.readyState == 4 && Request.status == 200) {
      var respo = Request.responseText;
      if (respo == "success") {
        window.location.reload();
      } else {
        document.getElementById("SignupError2").innerHTML = respo;
        document.getElementById("SignupError").classList.remove("d-none");
      }
    }
  };
  Request.open("POST", "signupProcess.php", true);
  Request.send(form);
}

// SignIn ________________________________________________________________________________________

function signin() {
  var email = document.getElementById("Email");
  var password = document.getElementById("Password");
  var rememberMe = document.getElementById("Remember");

  var form = new FormData();
  form.append("Email", email.value);
  form.append("Password", password.value);
  form.append("Remember", rememberMe.checked);

  var Request = new XMLHttpRequest();
  Request.onreadystatechange = function () {
    if (Request.readyState == 4 && Request.status == 200) {
      var respo = Request.responseText;
      if (respo == "success") {
        window.location = "index.php";
      } else {
        document.getElementById("SignInError2").innerHTML = respo;
        document.getElementById("SignInError").classList.remove("d-none");
      }
    }
  };
  Request.open("POST", "signinProcess.php", true);
  Request.send(form);
}

// forgot Password

function Forgotpassword() {
  var Email = document.getElementById("forEmail");
  var Request = new XMLHttpRequest();
  Request.onreadystatechange = function () {
    if (Request.readyState == 4 && Request.status == 200) {
      var resp = Request.responseText;
      document.getElementById("ForgotError2").innerHTML = resp;
      document.getElementById("ForgotError").classList.remove("d-none");
    }
  };

  Request.open(
    "GET",
    "ForgotPasswordProcess.php?forEmail=" + forEmail.value,
    true
  );
  Request.send();
}

// show password

let passwo = document.getElementById("password");
let showto = document.getElementById("showto");

showto.onclick = function () {
  if (passwo.type === "password") {
    passwo.setAttribute("type", "text");
    showto.classList.add("hide");
  } else {
    passwo.setAttribute("type", "password");
  }
};

// sign up validation

let lowercase = document.getElementById("Lower");
let uppercease = document.getElementById("higher");
let mnumber = document.getElementById("pnumber");
let speci = document.getElementById("special");
let milen = document.getElementById("chara");

function checkpassword(data) {
  const Lower = new RegExp("(?=.*[a-z])");
  const higher = new RegExp("(?=.*[A-Z])");
  const pnumber = new RegExp("(?=.*[0-9])");
  const special = new RegExp("(?=.*[!@#$%^&*])");
  const chara = new RegExp("(?=.{8,})");

  if (Lower.test(data)) {
    lowercase.classList.add("valide");
  } else {
    lowercase.classList.remove("valide");
  }
  if (higher.test(data)) {
    uppercease.classList.add("valide");
  } else {
    uppercease.classList.remove("valide");
  }
  if (pnumber.test(data)) {
    mnumber.classList.add("valide");
  } else {
    mnumber.classList.remove("valide");
  }
  if (special.test(data)) {
    speci.classList.add("valide");
  } else {
    speci.classList.remove("valide");
  }
  if (chara.test(data)) {
    milen.classList.add("valide");
  } else {
    milen.classList.remove("valide");
  }
}

// Reset Password

 

// Password Show section

// signin show password

let sishowto = document.getElementById("sishowto");
let password = document.getElementById("Password");

sishowto.onclick = function () {
  if (password.type === "password") {
    password.setAttribute("type", "text");
    sishowto.classList.add("hide");
  } else {
    password.setAttribute("type", "password");
  }
};

// Admin Signin

function AdminLogin() {
  var AdEmail = document.getElementById("AdEmail");
  var AdPassword = document.getElementById("AdPassword");

  var form = new FormData();
  form.append("AdEmail", AdEmail.value);
  form.append("AdPassword", AdPassword.value);

  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var resp = req.responseText;
      if (resp == "success") {
        SweetAlarerCorrectShow(
          "Welcome To Admin DashBoard",
          resp,
          "success"
        ).then(() => {
          window.location = "AdminDashboard.php";
        });
      } else {
        document.getElementById("AdminError2").innerHTML = resp;
        document.getElementById("AdminError").classList.remove("d-none");
        SweetAlarerErrorShow("Admin login failed", resp, "error");
      }
    }
  };
  req.open("POST", "AdminSinginProcess.php", true);
  req.send(form);
}

// User Loade

function loadeUsers(userpage) {
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var resp = req.responseText;
      document.getElementById("UserDetail").innerHTML = resp;
    }
  };
  req.open("GET", "LoadeUserProcess.php?userpage" + userpage, true);
  req.send();
}

// User Active Deactive

function ChangeUserStatus(id, status) {
  var request = new XMLHttpRequest();
  request.onreadystatechange = function () {
    if (request.readyState == 4 && request.status == 200) {
      var responce = request.responseText;
      if (responce == "Success") {
        window.location.reload();
      } else {
        alert(responce);
      }
    }
  };
  request.open(
    "GET",
    "ChangeUserStatusProcess.php?id=" + id + "&s=" + status,
    true
  );
  request.send();
}

// Seller Loade

function loadeSeller(sellerpage) {
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var resp = req.responseText;
      document.getElementById("seldeta").innerHTML = resp;
    }
  };
  req.open("GET", "LoadeSellerProcess.php?sellerpage=" + sellerpage, true);
  req.send();
}

// seller resgistraton

function selchangeView() {
  var Selloginbx = document.getElementById("Selloginbx");
  var Selsignbx = document.getElementById("Selsignbx");

  Selloginbx.classList.toggle("d-none");
  Selsignbx.classList.toggle("d-none");
}
function SellerSignup() {
  var sefname = document.getElementById("sefname");
  var selname = document.getElementById("selname");
  var senumber = document.getElementById("senumber");
  var seemail = document.getElementById("seemail");
  var sepassword = document.getElementById("sepassword");
  var seshopname = document.getElementById("seshopname");
  var seaddress = document.getElementById("seaddress");
  var seposcod = document.getElementById("seposcod");

  var form = new FormData();
  form.append("sefname", sefname.value);
  form.append("selname", selname.value);
  form.append("senumber", senumber.value);
  form.append("seemail", seemail.value);
  form.append("sepassword", sepassword.value);
  form.append("seshopname", seshopname.value);
  form.append("seaddress", seaddress.value);
  form.append("seposcod", seposcod.value);

  var Request = new XMLHttpRequest();
  Request.onreadystatechange = function () {
    if (Request.readyState == 4 && Request.status == 200) {
      var respo = Request.responseText;
      if (respo == "success") {
        window.location.reload();
      } else {
        document.getElementById("SellSUError2").innerHTML = respo;
        document.getElementById("SellSUError").classList.remove("d-none");
      }
    }
  };
  Request.open("POST", "SellerSignupProcess.php", true);
  Request.send(form);
}

// Seller Login

function SellerSignin() {
  var seloemail = document.getElementById("seloemail");
  var selopass = document.getElementById("selopass");
  var seloremb = document.getElementById("seloremb");

  var form = new FormData();
  form.append("seloemail", seloemail.value);
  form.append("selopass", selopass.value);
  form.append("seloremb", seloremb.checked);

  var Request = new XMLHttpRequest();
  Request.onreadystatechange = function () {
    if (Request.readyState == 4 && Request.status == 200) {
      var resp = Request.responseText;
      if (resp == "success") {
        SweetAlarerCorrectShow(
          "WelCome To Seller Dashboard",
          resp,
          "success"
        ).then(() => {
          window.location = "SellerDashboard.php";
        });
      } else {
        document.getElementById("SellSIError2").innerHTML = resp;
        document.getElementById("SellSIError").classList.remove("d-none");
      }
    }
  };
  Request.open("POST", "SellerSigninProcess.php", true);
  Request.send(form);
}

// Seller Password Forgot

function SellerForgotpassword() {
  var SelForEmaill = document.getElementById("SelForEmaill");
  var Request = new XMLHttpRequest();
  Request.onreadystatechange = function () {
    if (Request.readyState == 4 && Request.status == 200) {
      var resp = Request.responseText;
      if (resp == "success") {
        document.getElementById("new").classList.remove("d-none");
      } else {
        document.getElementById("SelforError2").innerHTML = resp;
        document.getElementById("SelforError").classList.remove("d-none");
      }
    }
  };

  Request.open(
    "GET",
    "SellerForgotPasswordProcess.php?SelForEmaill=" + SelForEmaill.value,
    true
  );
  Request.send();
}

// Seller Password Reset

function selchangepw() {
  var selnewpassword = document.getElementById("selnewpw");
  var selcomfermpw = document.getElementById("selcomfermpw");
  var selverifycode = document.getElementById("selverifycode");

  var form = new FormData();
  form.append("selnewpw", selnewpassword.value);
  form.append("selcomfermpw", selcomfermpw.value);
  form.append("selverifycode", selverifycode.value);

  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var responce = req.responseText;
      if (responce == "success") {
        SweetAlarerCorrectShow(
          "success Your Password Changed",
          responce,
          "success"
        ).then(() => {
          window.location = "SellerDashboard.php";
        });
      } else {
        document.getElementById("reseterorr2").innerHTML = responce;
        document.getElementById("resererorr").classList.remove("d-none");
      }
    }
  };
  req.open("POST", "SellerResetPasswordProcess.php", true);
  req.send(form);
}

// Seller Status Change

function ChangeSellerStatus(id, status) {
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var resp = req.responseText;
      if (resp == "success") {
        window.location.reload();
      } else {
        alert(resp);
      }
    }
  };
  req.open("GET", "ChangeSellerStatus.php?id=" + id + "&s=" + status, true);
  req.send();
}

// Add Product

// Add Categoris

function RegisterCategory() {
  var Category = document.getElementById("ProductCategory");
  var Categoryimg = document.getElementById("ProdCatImage");
  var form = new FormData();
  form.append("Category", Category.value);
  form.append("ProdCatImage", Categoryimg.files[0]);

  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var resp = req.responseText;
      if (resp == "success") {
        window.location.reload();
      } else {
        document.getElementById("producerror2").innerHTML = resp;
        document.getElementById("producerror").classList.remove("d-none");
      }
    }
  };
  req.open("POST", "RegisterCategoryProcess.php", true);
  req.send(form);
}
// Add Brand

function RegisterBrand() {
  var Brand = document.getElementById("ProductBrand");
  var form = new FormData();
  form.append("ProductBrand", Brand.value);

  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var resp = req.responseText;
      if (resp == "success") {
        window.location.reload();
      } else {
        document.getElementById("producerror2").innerHTML = resp;
        document.getElementById("producerror").classList.remove("d-none");
      }
    }
  };
  req.open("POST", "RegisterBrandProcess.php", true);
  req.send(form);
}
// Add Color

function RegisterColor() {
  var Color = document.getElementById("ProductColor");
  var form = new FormData();
  form.append("ProductColor", Color.value);

  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var resp = req.responseText;
      if (resp == "success") {
        window.location.reload();
      } else {
        document.getElementById("producerror2").innerHTML = resp;
        document.getElementById("producerror").classList.remove("d-none");
      }
    }
  };
  req.open("POST", "RegisterColorProcess.php", true);
  req.send(form);
}
// Add Size

function RegisterSize() {
  var size = document.getElementById("ProductSize");
  var form = new FormData();
  form.append("ProductSize", size.value);

  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var resp = req.responseText;
      if (resp == "success") {
        window.location.reload();
      } else {
        document.getElementById("producsizeerror2").innerHTML = resp;
        document.getElementById("producsizeerror").classList.remove("d-none");
      }
    }
  };
  req.open("POST", "RegisterSizeProcess.php", true);
  req.send(form);
}
// Add Version

function RegisterVersion() {
  var version = document.getElementById("ProductVersion");
  var form = new FormData();
  form.append("ProductVersion", version.value);

  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var resp = req.responseText;
      if (resp == "success") {
        window.location.reload();
      } else {
        document.getElementById("producvererror2").innerHTML = resp;
        document.getElementById("producvererror").classList.remove("d-none");
      }
    }
  };
  req.open("POST", "RegisterVersionProcess.php", true);
  req.send(form);
}

// Register Product

function AdmRegisterProducts() {
  var ProductShop = document.getElementById("ProductShopp");
  var productName = document.getElementById("productName");
  var ProductDesc = document.getElementById("ProductDesc");
  var ProductCat = document.getElementById("ProductCat");
  var ProductBrand = document.getElementById("ProductBrandd");
  var ProductColor = document.getElementById("ProductColored");
  var ProductSize = document.getElementById("ProductSizeed");
  var ProductImage = document.getElementById("ProductImage");

  var RegSubDescrip = document.getElementById("RegSubDescrip");
  var RegMete = document.getElementById("RegMete");
  var RegVers = document.getElementById("RegVers");
  var Regcapa = document.getElementById("Regcapa");
  var ProductVersioon = document.getElementById("ProductVersioon");
  var RegSubImage1 = document.getElementById("RegSubImage1");
  var RegSubImage2 = document.getElementById("RegSubImage2");
  var RegSubImage3 = document.getElementById("RegSubImage3");
  var RegSubImage4 = document.getElementById("RegSubImage4");

  var form = new FormData();
  form.append("ProductShopp", ProductShop.value);
  form.append("productName", productName.value);
  form.append("ProductDesc", ProductDesc.value);
  form.append("ProductCat", ProductCat.value);
  form.append("ProductBrand", ProductBrand.value);
  form.append("ProductColor", ProductColor.value);
  form.append("ProductSize", ProductSize.value);
  form.append("ProductImage", ProductImage.files[0]);

  form.append("RegSubDescrip", RegSubDescrip.value);
  form.append("RegMete", RegMete.value);
  form.append("RegVers", RegVers.value);
  form.append("Regcapa", Regcapa.value);
  form.append("ProductVersioon", ProductVersioon.value);
  form.append("RegSubImage1", RegSubImage1.files[0]);
  form.append("RegSubImage2", RegSubImage2.files[0]);
  form.append("RegSubImage3", RegSubImage3.files[0]);
  form.append("RegSubImage4", RegSubImage4.files[0]);

  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var resp = req.responseText;
      if (resp == "success") {
        SweetAlarerCorrectShow(
          "Your Product has Register successfull",
          resp,
          "success"
        ).then(() => {
          window.location.reload();
        });
      } else {
        document.getElementById("regproducerror2").innerHTML = resp;
        document.getElementById("regproducerror").classList.remove("d-none");
        SweetAlarerErrorShow(
          "Your Product has Register Field",
          resp,
          "error"
        ).then(() => {
          window.location.reload();
        });
      }
    }
  };
  req.open("POST", "RegisterProductProcesss.php", true);
  req.send(form);
}

// Loade Product

function loadeProduct(productpage) {
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var resp = req.responseText;
      document.getElementById("produdeta").innerHTML = resp;
    }
  };
  req.open("GET", "LoadeProductProcess.php?productpage=" + productpage, true);
  req.send();
}

// Product Status Change

function ChangeProductStatus(id, status) {
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var resp = req.responseText;
      if (resp == "success") {
        window.location.reload();
      } else {
        alert(resp);
      }
    }
  };
  req.open("GET", "ChangeProductStatus.php?id=" + id + "&s=" + status, true);
  req.send();
}

// Update Get Product

function AdmLoadeUpdateProducts(id) {
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var resp = req.responseText;
      var data = JSON.parse(resp);
      document.getElementById("ProductUpId").value = data.id;
      document.getElementById("UpdateProdShop").value = data.seller_id;
      document.getElementById("UpdateProdName").value = data.name;
      document.getElementById("UpdateProdDesc").value = data.discription;
      document.getElementById("UpdateProdCat").value = data.category_id;
      document.getElementById("UpdateProdBrandd").value = data.brand_id;
      document.getElementById("UpdateProdColored").value = data.color_id;
      document.getElementById("UpdateProdSizeed").value = data.size_id;
      document.getElementById("ProdUpdateImgTag").src = data.prodimg;

      document.getElementById("UpdateProdVersiion").value = data.version_id;
      document.getElementById("UpProMeterial").value = data.meterial;
      document.getElementById("UpProVersion").value = data.version;
      document.getElementById("UpProCapability").value = data.capability;
      document.getElementById("UpSubDesc").value = data.subdes;
      document.getElementById("UpSubImage1").src = data.subimg1;
      document.getElementById("UpSubImage2").src = data.subimg2;
      document.getElementById("UpSubImage3").src = data.subimg3;
      document.getElementById("UpSubImage4").src = data.subimg4;

      new bootstrap.Modal(document.getElementById("updateproducts")).show();
    }
  };
  req.open("POST", "GetProductProcesss.php?id=" + id, true);
  req.send();
}

// Admin Update Product

function AdmUpdateProducts() {
  var id = document.getElementById("ProductUpId");
  var shopname = document.getElementById("UpdateProdShop");
  var Name = document.getElementById("UpdateProdName");
  var Description = document.getElementById("UpdateProdDesc");
  var category = document.getElementById("UpdateProdCat");
  var brand = document.getElementById("UpdateProdBrandd");
  var color = document.getElementById("UpdateProdColored");
  var size = document.getElementById("UpdateProdSizeed");
  var UpdateProdImage = document.getElementById("UpdateProdImage");

  var UpdateProdVersiion = document.getElementById("UpdateProdVersiion");
  var UpProMeterial = document.getElementById("UpProMeterial");
  var UpProCapability = document.getElementById("UpProCapability");
  var UpSubDesc = document.getElementById("UpSubDesc");
  var UpsubTagimg1 = document.getElementById("UpsubTagimg1");
  var UpsubTagimg2 = document.getElementById("UpsubTagimg2");
  var UpsubTagimg3 = document.getElementById("UpsubTagimg3");
  var UpsubTagimg4 = document.getElementById("UpsubTagimg4");

  var form = new FormData();
  form.append("id", id.value);
  form.append("shopname", shopname.value);
  form.append("Name", Name.value);
  form.append("Description", Description.value);
  form.append("category", category.value);
  form.append("brand", brand.value);
  form.append("color", color.value);
  form.append("size", size.value);
  form.append("UpdateProdImage", UpdateProdImage.files[0]);

  form.append("UpdateProdVersiion", UpdateProdVersiion.value);
  form.append("UpProMeterial", UpProMeterial.value);
  form.append("UpProVersion", UpProVersion.value);
  form.append("UpProCapability", UpProCapability.value);
  form.append("UpSubDesc", UpSubDesc.value);
  form.append("UpsubTagimg1", UpsubTagimg1.files[0]);
  form.append("UpsubTagimg2", UpsubTagimg2.files[0]);
  form.append("UpsubTagimg3", UpsubTagimg3.files[0]);
  form.append("UpsubTagimg4", UpsubTagimg4.files[0]);

  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var resp = req.responseText;
      if (resp == "success") {
        SweetAlarerCorrectShow(
          "Your Product has Update successfull",
          resp,
          "success"
        ).then(() => {
          window.location.reload();
        });
      } else {
        document.getElementById("upproducerror2").innerHTML = resp;
        document.getElementById("upproducerror").classList.remove("d-none");
        SweetAlarerErrorShow("Your Product Update Erorr", resp, "error");
      }
    }
  };
  req.open("POST", "UpdateProductProcesss.php", true);
  req.send(form);
}

// Change img

function UpdateProductimg() {
  var Upimage = document.getElementById("UpdateProdImage");
  var PreviewImg = document.getElementById("ProdUpdateImgTag");

  var url = window.URL.createObjectURL(Upimage.files[0]);
  PreviewImg.src = url;
}

function UpdateProductDesSubImg1() {
  var Upsubimagetag1 = document.getElementById("UpsubTagimg1");
  var PreviewSubImge1 = document.getElementById("UpSubImage1");

  var url = window.URL.createObjectURL(Upsubimagetag1.files[0]);
  PreviewSubImge1.src = url;
}

function UpdateProductDesSubImg2() {
  var Upsubimagetag2 = document.getElementById("UpsubTagimg2");
  var PreviewSubImge2 = document.getElementById("UpSubImage2");

  var url = window.URL.createObjectURL(Upsubimagetag2.files[0]);
  PreviewSubImge2.src = url;
}

function UpdateProductDesSubImg3() {
  var Upsubimagetag3 = document.getElementById("UpsubTagimg3");
  var PreviewSubImge3 = document.getElementById("UpSubImage3");

  var url = window.URL.createObjectURL(Upsubimagetag3.files[0]);
  PreviewSubImge3.src = url;
}

function UpdateProductDesSubImg4() {
  var Upsubimagetag4 = document.getElementById("UpsubTagimg4");
  var PreviewSubImge4 = document.getElementById("UpSubImage4");

  var url = window.URL.createObjectURL(Upsubimagetag4.files[0]);
  PreviewSubImge4.src = url;
}

// sweet Alert

function SweetAlarerCorrectShow(title, text, icon) {
  return Swal.fire({
    title: title,
    text: text,
    icon: icon,
    color: "#33a001",
  });
}
function SweetAlarerErrorShow(title, text, icon) {
  return Swal.fire({
    title: title,
    text: text,
    icon: icon,
    color: "#ff0000",
  });
}

// Add stock

function AdminStockAdd() {
  var AdStoShopName = document.getElementById("AdStoShopName");
  var AdStockPrame = document.getElementById("AdStockPrame");
  var AdStockQty = document.getElementById("AdStockQty");
  var AdStoPrice = document.getElementById("AdStoPrice");

  var form = new FormData();
  form.append("AdStoShopName", AdStoShopName.value);
  form.append("AdStockPrame", AdStockPrame.value);
  form.append("AdStockQty", AdStockQty.value);
  form.append("AdStoPrice", AdStoPrice.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var responce = req.responseText;
      if (responce == "success") {
        SweetAlarerCorrectShow(
          "Your Stock has Register successfull",
          responce,
          "success"
        ).then(() => {
          window.location.reload();
        });
      } else {
        document.getElementById("AdminStockError2").innerHTML = responce;
        document.getElementById("AdminStockError").classList.remove("d-none");
        SweetAlarerErrorShow(
          "Your Stock has Register Field",
          responce,
          "error"
        );
      }
    }
  };
  req.open("POST", "AdminStockRegister.php", true);
  req.send(form);
}

// ShopName Click To Loade Product
function AddStockProductView() {
  var Stocdata = document.getElementById("AdStoShopName");
  var form = new FormData();
  form.append("stock", Stocdata.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var responce = req.responseText;
      // alert(responce);
      document.getElementById("AdStoShoCliLoaPro").innerHTML = responce;
    }
  };
  req.open("POST", "StockProductLoade.php", true);
  req.send(form);
}

function ModalAdAdStock() {
  var ModalAdShopName = document.getElementById("ModalAdShopName");
  var ModalAdStockPrame = document.getElementById("ModalAdStockPrame");
  var ModalAdQuantity = document.getElementById("ModalAdQuantity");
  var ModalAdPrice = document.getElementById("ModalAdPrice");

  var form = new FormData();
  form.append("ModalAdShopName", ModalAdShopName.value);
  form.append("ModalAdStockPrame", ModalAdStockPrame.value);
  form.append("ModalAdQuantity", ModalAdQuantity.value);
  form.append("ModalAdPrice", ModalAdPrice.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var responce = req.responseText;
      if (responce == "success") {
        SweetAlarerCorrectShow(
          "Your Stock has Register successfull",
          responce,
          "success"
        ).then(() => {
          window.location.reload();
        });
      } else {
        document.getElementById("ModelAddStockErorr2").innerHTML = responce;
        document
          .getElementById("ModelAddStockErorr")
          .classList.remove("d-none");
        SweetAlarerErrorShow(
          "Your Stock has Register Field",
          responce,
          "error"
        );
      }
    }
  };
  req.open("POST", "AdminModalStockRegister.php", true);
  req.send(form);
}
function ModalAddStockShops() {
  var ModalStocdata = document.getElementById("ModalAdShopName");
  var form = new FormData();
  form.append("ModalStocdata", ModalStocdata.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var responce = req.responseText;
      // alert(responce);
      document.getElementById("ModalProdoLoadBody").innerHTML = responce;
    }
  };
  req.open("POST", "StockModalProductLoade.php", true);
  req.send(form);
}

// stock loade

function AdmStockLoade(stockpage) {
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var resp = req.responseText;
      document.getElementById("StockListTableBody").innerHTML = resp;
    }
  };
  req.open("GET", "LoadeStockProcess.php?stockpage=" + stockpage, true);
  req.send();
}

// Change Stock Status

function ChangeStockStatus(id, status) {
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var resp = req.responseText;
      if (resp == "success") {
        window.location.reload();
      } else {
        alert(resp);
      }
    }
  };
  req.open("GET", "ChangeStockStatus.php?id=" + id + "&s=" + status, true);
  req.send();
}

// Admin forgot Password

function AdminForgotpassword() {
  var ForAdminEmaill = document.getElementById("ForAdminEmaill");
  var Request = new XMLHttpRequest();
  Request.onreadystatechange = function () {
    if (Request.readyState == 4 && Request.status == 200) {
      var resp = Request.responseText;
      document.getElementById("AdforErorr2").innerHTML = resp;
      document.getElementById("AdforErorr").classList.remove("d-none");
    }
  };

  Request.open(
    "GET",
    "AdminForgotPasswordProcess.php?ForAdminEmaill=" + ForAdminEmaill.value,
    true
  );
  Request.send();
}

// Admin Password Reset

function adminchangepw() {
  var AdminNewPw = document.getElementById("AdminNewPw");
  var AdminCompw = document.getElementById("AdminCompw");
  var adminverifycode = document.getElementById("adminverifycode");

  var form = new FormData();
  form.append("AdminNewPw", AdminNewPw.value);
  form.append("AdminCompw", AdminCompw.value);
  form.append("adminverifycode", adminverifycode.value);

  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var responce = req.responseText;
      if (responce == "success") {
        SweetAlarerCorrectShow(
          "success Your Password Changed",
          responce,
          "success"
        ).then(() => {
          window.location = "AdminDashboard.php";
        });
      } else {
        document.getElementById("adminreseterorr2").innerHTML = responce;
        document.getElementById("adminresererorr").classList.remove("d-none");
      }
    }
  };
  req.open("POST", "AdminResetPasswordProcess.php", true);
  req.send(form);
}

// User Repots

function UserRepotsList() {
  var AlluserData = document.getElementById("AdminAllUserReports");
  var form = new FormData();
  form.append("AdminAllUserReports", AlluserData.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var responce = req.responseText;
      // alert(responce);
      document.getElementById("UserReports").innerHTML = responce;
    }
  };
  req.open("POST", "AllUserRepots.php", true);
  req.send(form);
}

function AdminAciveUserLoade() {
  var ActiveuserData = document.getElementById("ActivUser");
  var form = new FormData();
  form.append("ActivUser", ActiveuserData.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var responce = req.responseText;
      // alert(responce);
      document.getElementById("UserReports").innerHTML = responce;
    }
  };
  req.open("POST", "ActiveUserRepots.php", true);
  req.send(form);
}

function AdminDeactiveUserLoade() {
  var InnactiveuserData = document.getElementById("InnactiveUser");
  var form = new FormData();
  form.append("InnactiveUser", InnactiveuserData.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var responce = req.responseText;
      // alert(responce);
      document.getElementById("UserReports").innerHTML = responce;
    }
  };
  req.open("POST", "InnactiveUserRepots.php", true);
  req.send(form);
}

// User List Print

function UserReportsPdf() {
  var orginaluser = document.body.innerHTML;
  var PrintArea = document.getElementById("UserReports");

  document.body.innerHTML = PrintArea.innerHTML;

  window.print();

  document.body.innerHTML = orginaluser;
}

// Seller Reports

function SellerRepotsList() {
  var AllSellerData = document.getElementById("AdminAllSellerReports");
  var form = new FormData();
  form.append("AdminAllSellerReports", AllSellerData.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var responce = req.responseText;
      // alert(responce);
      document.getElementById("SellerReports").innerHTML = responce;
    }
  };
  req.open("POST", "AllSellerRepots.php", true);
  req.send(form);
}

function AdminAciveSellerLoade() {
  var ActivesellerData = document.getElementById("ActivSeller");
  var form = new FormData();
  form.append("ActivSeller", ActivesellerData.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var responce = req.responseText;
      // alert(responce);
      document.getElementById("SellerReports").innerHTML = responce;
    }
  };
  req.open("POST", "ActiveSellerRepots.php", true);
  req.send(form);
}

function AdminDeactiveSellerLoade() {
  var InnactivesellerData = document.getElementById("InnactiveSeller");
  var form = new FormData();
  form.append("InnactiveSeller", InnactivesellerData.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var responce = req.responseText;
      // alert(responce);
      document.getElementById("SellerReports").innerHTML = responce;
    }
  };
  req.open("POST", "InnactiveSellerRepots.php", true);
  req.send(form);
}

// Seller List Print

function SellerReportsPdf() {
  var orginalSeller = document.body.innerHTML;
  var PrintArea = document.getElementById("SellerReports");

  document.body.innerHTML = PrintArea.innerHTML;

  window.print();

  document.body.innerHTML = orginalSeller;
}

// Listning Loade

function loadeList(listpage) {
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var resp = req.responseText;
      document.getElementById("Listdeta").innerHTML = resp;
    }
  };
  req.open("GET", "LoadeListningProductProcess.php?listpage=" + listpage, true);
  req.send();
}

function ChangeProductList(id, list) {
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var resp = req.responseText;
      if (resp == "success") {
        window.location.reload();
      } else {
        alert(resp);
      }
    }
  };
  req.open("GET", "ChangeProductList.php?id=" + id + "&l=" + list, true);
  req.send();
}

// Product Reports

function ProductRepotsList() {
  var AllProductData = document.getElementById("AdminAllProductReports");
  var form = new FormData();
  form.append("AdminAllProductReports", AllProductData.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var responce = req.responseText;
      // alert(responce);
      document.getElementById("ProductReports").innerHTML = responce;
    }
  };
  req.open("POST", "AllProductRepots.php", true);
  req.send(form);
}

function AcctiveProductRepotsList() {
  var ActiveProdData = document.getElementById("AdminActiveProductReports");
  var form = new FormData();
  form.append("AdminActiveProductReports", ActiveProdData.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var responce = req.responseText;
      // alert(responce);
      document.getElementById("ProductReports").innerHTML = responce;
    }
  };
  req.open("POST", "ActiveProductRepots.php", true);
  req.send(form);
}

function InnacProductRepotsList() {
  var InnactiveProduData = document.getElementById("AdminInnacProductReports");
  var form = new FormData();
  form.append("AdminInnacProductReports", InnactiveProduData.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var responce = req.responseText;
      // alert(responce);
      document.getElementById("ProductReports").innerHTML = responce;
    }
  };
  req.open("POST", "InnactiveProductRepots.php", true);
  req.send(form);
}

// Product List Print

function ProductReportsPdf() {
  var orginalProduct = document.body.innerHTML;
  var PrintArea = document.getElementById("ProductReports");

  document.body.innerHTML = PrintArea.innerHTML;

  window.print();

  document.body.innerHTML = orginalProduct;
}

// Stock Reports

function StockRepotsList() {
  var AllStockData = document.getElementById("AdminAllStockReports");
  var form = new FormData();
  form.append("AdminAllStockReports", AllStockData.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var responce = req.responseText;
      // alert(responce);
      document.getElementById("StockReports").innerHTML = responce;
    }
  };
  req.open("POST", "AllStockRepots.php", true);
  req.send(form);
}

function AcctiveStockRepotsList() {
  var ActivestockData = document.getElementById("AdminActiveStockReports");
  var form = new FormData();
  form.append("AdminActiveStockReports", ActivestockData.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var responce = req.responseText;
      // alert(responce);
      document.getElementById("StockReports").innerHTML = responce;
    }
  };
  req.open("POST", "ActiveStockRepots.php", true);
  req.send(form);
}

function InnacStockRepotsList() {
  var InnactiveStockData = document.getElementById("AdminInnacStockReports");
  var form = new FormData();
  form.append("AdminInnacStockReports", InnactiveStockData.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var responce = req.responseText;
      // alert(responce);
      document.getElementById("StockReports").innerHTML = responce;
    }
  };
  req.open("POST", "InnactiveStockRepots.php", true);
  req.send(form);
}

// Stock List Print

function StockReportsPdf() {
  var orginalStock = document.body.innerHTML;
  var PrintArea = document.getElementById("StockReports");

  document.body.innerHTML = PrintArea.innerHTML;

  window.print();

  document.body.innerHTML = orginalStock;
}

// Listing Reports

function ListRepotsList() {
  var AllListData = document.getElementById("AdminAllListReports");
  var form = new FormData();
  form.append("AdminAllListReports", AllListData.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var responce = req.responseText;
      // alert(responce);
      document.getElementById("ListingReports").innerHTML = responce;
    }
  };
  req.open("POST", "AllListingRepots.php", true);
  req.send(form);
}

function AcctiveListingRepotsList() {
  var ActiveListkData = document.getElementById("AdminActiveListReports");
  var form = new FormData();
  form.append("AdminActiveListReports", ActiveListkData.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var responce = req.responseText;
      // alert(responce);
      document.getElementById("ListingReports").innerHTML = responce;
    }
  };
  req.open("POST", "ActiveListRepots.php", true);
  req.send(form);
}

// Stock List Print

function ListReportsPdf() {
  var orginalList = document.body.innerHTML;
  var PrintArea = document.getElementById("ListingReports");

  document.body.innerHTML = PrintArea.innerHTML;

  window.print();

  document.body.innerHTML = orginalList;
}

// Seller Poduct Register

function SellerProductRegis(OD) {
  var SellName = document.getElementById("SellName");
  var SelDashShopName = document.getElementById("SelDashShopName");
  var SellDesc = document.getElementById("SellDesc");
  var SellCate = document.getElementById("SellCate");
  var SellBrand = document.getElementById("SellBrand");
  var SellColo = document.getElementById("SellColo");
  var SellSize = document.getElementById("SellSize");
  var SellVers = document.getElementById("SellVers");
  var SellMete = document.getElementById("SellMete");
  var SellSubVer = document.getElementById("SellSubVer");
  var SellCapabili = document.getElementById("SellCapabili");
  var SellSubDesc = document.getElementById("SellSubDesc");
  var SellProduImg = document.getElementById("SellProduImg");
  var SellImg1 = document.getElementById("SellImg1");
  var SellImg2 = document.getElementById("SellImg2");
  var SellImg3 = document.getElementById("SellImg3");
  var SellImg4 = document.getElementById("SellImg4");
  var form = new FormData();
  form.append("SellName", SellName.value);
  form.append("SelDashShopName", SelDashShopName.value);
  form.append("SellDesc", SellDesc.value);
  form.append("SellCate", SellCate.value);
  form.append("SellBrand", SellBrand.value);
  form.append("SellColo", SellColo.value);
  form.append("SellSize", SellSize.value);
  form.append("SellVers", SellVers.value);
  form.append("SellMete", SellMete.value);
  form.append("SellSubVer", SellSubVer.value);
  form.append("SellCapabili", SellCapabili.value);
  form.append("SellSubDesc", SellSubDesc.value);
  form.append("SellProduImg", SellProduImg.files[0]);
  form.append("SellImg1", SellImg1.files[0]);
  form.append("SellImg2", SellImg2.files[0]);
  form.append("SellImg3", SellImg3.files[0]);
  form.append("SellImg4", SellImg4.files[0]);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var responce = req.responseText;
      if (responce == "success") {
        SweetAlarerCorrectShow(
          "Your Product has Register successfull",
          responce,
          "success"
        ).then(() => {
          window.location.reload();
        });
      } else {
        document.getElementById("sellregproducerror2").innerHTML = responce;
        document
          .getElementById("sellregproducerror")
          .classList.remove("d-none");
        SweetAlarerErrorShow(
          "Your Product has Register Field",
          responce,
          "error"
        );
      }
    }
  };
  req.open("POST", "SellerProductRegister.php?OD=" + OD, true);
  req.send(form);
}
// Seller Stock Register

function SellerStock(id) {
  var SellStProName = document.getElementById("SellStProName");
  var SelDashShopName = document.getElementById("SelDashShopName");
  var SellStQty = document.getElementById("SellStQty");
  var SellStPrice = document.getElementById("SellStPrice");

  var form = new FormData();
  form.append("SellStProName", SellStProName.value);
  form.append("SelDashShopName", SelDashShopName.value);
  form.append("SellStQty", SellStQty.value);
  form.append("SellStPrice", SellStPrice.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var responce = req.responseText;
      if (responce == "success") {
        SweetAlarerCorrectShow(
          "Your Stock has Register successfull",
          responce,
          "success"
        ).then(() => {
          window.location.reload();
        });
      } else {
        document.getElementById("sellregpstockerror2").innerHTML = responce;
        document
          .getElementById("sellregpstockerror")
          .classList.remove("d-none");
        SweetAlarerErrorShow(
          "Your Stock has Register Field",
          responce,
          "error"
        );
      }
    }
  };
  req.open("POST", "SellerStockRegister.php?id=" + id, true);
  req.send(form);
}

// Seller Profile Update

function SellerProfileUpdate(id) {
  var SellProId = document.getElementById("SellProId");
  var SellFirstName = document.getElementById("SellFirstName");
  var SellLastName = document.getElementById("SellLastName");
  var SellEmail = document.getElementById("SellEmail");
  var SellShopNam = document.getElementById("SellShopNam");
  var SellNumbe = document.getElementById("SellNumbe");
  var SellPostal = document.getElementById("SellPostal");
  var SellAddress = document.getElementById("SellAddress");

  var form = new FormData();
  form.append("SellProId", SellProId.value);
  form.append("SellFirstName", SellFirstName.value);
  form.append("SellLastName", SellLastName.value);
  form.append("SellEmail", SellEmail.value);
  form.append("SellShopNam", SellShopNam.value);
  form.append("SellNumbe", SellNumbe.value);
  form.append("SellPostal", SellPostal.value);
  form.append("SellAddress", SellAddress.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var resp = req.responseText;
      if (resp == "success") {
        SweetAlarerCorrectShow(
          "Your Profile Update successfull",
          resp,
          "success"
        ).then(() => {
          window.location.reload();
        });
      } else {
        SweetAlarerErrorShow("Your Product Update Erorr", resp, "error").then(
          () => {
            window.location.reload();
          }
        );
      }
    }
  };
  req.open("POST", "UpdateProfileProcesss.php?id=" + id, true);
  req.send(form);
}
// Seller Profile image Change

function UpdateSelProImg() {
  var SellerImage = document.getElementById("shop_img");
  var SellerImageTag = document.getElementById("SellerImageTag");

  var url = window.URL.createObjectURL(SellerImage.files[0]);
  SellerImageTag.src = url;
}

// Seller Product Loade

function SellerProduct(sellerProdupage) {
  var SelProdectId = document.getElementById("SelProdectId");

  var form = new FormData();
  form.append("SelProdectId", SelProdectId.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var resp = req.responseText;
      document.getElementById("selleprodata").innerHTML = resp;
    }
  };
  req.open(
    "POST",
    "LoadeSellerProductProcess.php?sellerProdupage=" + sellerProdupage,
    true
  );
  req.send(form);
}

function sellerproductstat(id) {
  new bootstrap.Modal(document.getElementById("sellerProductmode")).show();
}

// Seller Get Product

function SellerLoadeUpdateProducts(id) {
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var resp = req.responseText;
      var data = JSON.parse(resp);
      document.getElementById("SellerProductUpId").value = data.id;
      document.getElementById("UpdateSellerProdShop").value = data.seller_id;
      document.getElementById("SelleUpdateProdName").value = data.name;
      document.getElementById("SelleUpdateProdDesc").value = data.discription;
      document.getElementById("SelleUpdateProdCat").value = data.category_id;
      document.getElementById("SelleUpdateProdBrandd").value = data.brand_id;
      document.getElementById("SelleUpdateProdColored").value = data.color_id;
      document.getElementById("SelleUpdateProdSizeed").value = data.size_id;
      document.getElementById("SelleProdUpdateImgTag").src = data.prodimg;

      document.getElementById("SelleUpdateProdVersiion").value =
        data.version_id;
      document.getElementById("SelleUpProMeterial").value = data.meterial;
      document.getElementById("SelleUpProVersion").value = data.version;
      document.getElementById("SelleUpProCapability").value = data.capability;
      document.getElementById("SelleUpSubDesc").value = data.subdes;
      document.getElementById("SelleUpSubImage1").src = data.subimg1;
      document.getElementById("SelleUpSubImage2").src = data.subimg2;
      document.getElementById("SelleUpSubImage3").src = data.subimg3;
      document.getElementById("SelleUpSubImage4").src = data.subimg4;

      new bootstrap.Modal(
        document.getElementById("sellerupdateproducts")
      ).show();
    }
  };
  req.open("POST", "GetSellerProductProcesss.php?id=" + id, true);
  req.send();
}

// Seller Update Product

function SelleUpdateProducts(ID) {
  var id = document.getElementById("SellerProductUpId");
  var shopname = document.getElementById("UpdateSellerProdShop");
  var Name = document.getElementById("SelleUpdateProdName");
  var Description = document.getElementById("SelleUpdateProdDesc");
  var category = document.getElementById("SelleUpdateProdCat");
  var brand = document.getElementById("SelleUpdateProdBrandd");
  var color = document.getElementById("SelleUpdateProdColored");
  var size = document.getElementById("SelleUpdateProdSizeed");
  var UpdateProdImage = document.getElementById("SelleUpdateProdImage");

  var UpdateProdVersiion = document.getElementById("SelleUpdateProdVersiion");
  var UpProMeterial = document.getElementById("SelleUpProMeterial");
  var UpVersion = document.getElementById("SelleUpProVersion");
  var UpProCapability = document.getElementById("SelleUpProCapability");
  var UpSubDesc = document.getElementById("SelleUpSubDesc");
  var UpsubTagimg1 = document.getElementById("SelleUpsubTagimg1");
  var UpsubTagimg2 = document.getElementById("SelleUpsubTagimg2");
  var UpsubTagimg3 = document.getElementById("SelleUpsubTagimg3");
  var UpsubTagimg4 = document.getElementById("SelleUpsubTagimg4");

  var form = new FormData();
  form.append("id", id.value);
  form.append("shopname", shopname.value);
  form.append("Name", Name.value);
  form.append("Description", Description.value);
  form.append("category", category.value);
  form.append("brand", brand.value);
  form.append("color", color.value);
  form.append("size", size.value);
  form.append("SelleUpdateProdImage", UpdateProdImage.files[0]);

  form.append("SelleUpdateProdVersiion", UpdateProdVersiion.value);
  form.append("SelleUpProMeterial", UpProMeterial.value);
  form.append("SelleUpProVersion", UpVersion.value);
  form.append("SelleUpProCapability", UpProCapability.value);
  form.append("SelleUpSubDesc", UpSubDesc.value);
  form.append("SelleUpsubTagimg1", UpsubTagimg1.files[0]);
  form.append("SelleUpsubTagimg2", UpsubTagimg2.files[0]);
  form.append("SelleUpsubTagimg3", UpsubTagimg3.files[0]);
  form.append("SelleUpsubTagimg4", UpsubTagimg4.files[0]);

  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var resp = req.responseText;
      if (resp == "success") {
        SweetAlarerCorrectShow(
          "Your Product has Update successfull",
          resp,
          "success"
        ).then(() => {
          window.location.reload();
        });
      } else {
        document.getElementById("upproducerror2").innerHTML = resp;
        document.getElementById("upproducerror").classList.remove("d-none");
        SweetAlarerErrorShow("Your Product Update Erorr", resp, "error");
      }
    }
  };
  req.open("POST", "SellerUpdateProductProcesss.php?ID=" + ID, true);
  req.send(form);
}

// Seller Change img

function SelleUpdateProductimg() {
  var Upimage = document.getElementById("SelleUpdateProdImage");
  var PreviewImg = document.getElementById("SelleProdUpdateImgTag");

  var url = window.URL.createObjectURL(Upimage.files[0]);
  PreviewImg.src = url;
}

function SelleUpdateProductDesSubImg1() {
  var Upsubimagetag1 = document.getElementById("SelleUpsubTagimg1");
  var PreviewSubImge1 = document.getElementById("SelleUpSubImage1");

  var url = window.URL.createObjectURL(Upsubimagetag1.files[0]);
  PreviewSubImge1.src = url;
}

function SelleUpdateProductDesSubImg2() {
  var Upsubimagetag2 = document.getElementById("SelleUpsubTagimg2");
  var PreviewSubImge2 = document.getElementById("SelleUpSubImage2");

  var url = window.URL.createObjectURL(Upsubimagetag2.files[0]);
  PreviewSubImge2.src = url;
}

function SelleUpdateProductDesSubImg3() {
  var Upsubimagetag3 = document.getElementById("SelleUpsubTagimg3");
  var PreviewSubImge3 = document.getElementById("SelleUpSubImage3");

  var url = window.URL.createObjectURL(Upsubimagetag3.files[0]);
  PreviewSubImge3.src = url;
}

function SelleUpdateProductDesSubImg4() {
  var Upsubimagetag4 = document.getElementById("SelleUpsubTagimg4");
  var PreviewSubImge4 = document.getElementById("SelleUpSubImage4");

  var url = window.URL.createObjectURL(Upsubimagetag4.files[0]);
  PreviewSubImge4.src = url;
}

// Admin Product Band Changers

function ChangeProductAction(id, band) {
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var resp = req.responseText;
      if (resp == "success") {
        window.location.reload();
      } else {
        alert(resp);
      }
    }
  };
  req.open("GET", "ChangeProductBand.php?id=" + id + "&b=" + band, true);
  req.send();
}

// NavBar Category Products Loade

function NavBarCatLoade(id) {
  var ModalStocdata = document.getElementById("ModalAdShopName");
  var form = new FormData();
  form.append("ModalStocdata", ModalStocdata.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var responce = req.responseText;
      // alert(responce);
      document.getElementById("ModalProdoLoadBody").innerHTML = responce;
    }
  };
  req.open("POST", "StockModalProductLoade.php?id=" + id, true);
  req.send(form);
}

// User Products Search

function usearsearch(UserPage) {
  var usearsearch = document.getElementById("usearsearch");

  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var respo = req.responseText;
      document.getElementById("UseRSearchData").innerHTML = respo;
    }
  };
  req.open(
    "GET",
    "UsearProductsSearch.php?usearsearch=" +
      usearsearch.value +
      "&UserPage=" +
      UserPage,
    true
  );
  req.send();
}

// Home Product Loade

function HomeProduct(HomeProduct) {
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var respo = req.responseText;
      document.getElementById("HomeProductData").innerHTML = respo;
    }
  };
  req.open("GET", "HomeProductsLoade.php?HomeProduct=" + HomeProduct, true);
  req.send();
}
// Single Product Loade

function SingleProduct(SingleProduct) {
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var respo = req.responseText;
      document.getElementById("HomeSingleProdData").innerHTML = respo;
    }
  };
  req.open(
    "GET",
    "SingleProductLoade.php?SingleProduct=" + SingleProduct,
    true
  );
  req.send();
}

// Seller Shop Follow

function usefollow(uid) {
  var sid = document.getElementById("usersellerid");
  var form = new FormData();
  form.append("sid", sid.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var respo = req.responseText;
      if (respo == "success") {
        window.location.reload();
      } else {
        SweetAlarerCorrectShow("Following UNSuccessFull", respo, "error").then(
          () => {
            window.location.reload();
          }
        );
      }
    }
  };
  req.open("POST", "SellerFollow.php?uid=" + uid, true);
  req.send(form);
}

// Sweet Alart Popup

function sweeralerpopcorr(title, text, icon) {
  return Swal.fire({
    position: "top-end",
    icon: icon,
    title: title,
    text: text,
    showConfirmButton: false,
    timer: 1500,
  });
}

// Seller UnFollow

function Unusefollow(uid) {
  var sid = document.getElementById("usersellerid");
  var form = new FormData();
  form.append("sid", sid.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var respo = req.responseText;
      if (respo == "success") {
        window.location.reload();
      } else {
        SweetAlarerCorrectShow(
          "UnFollowing UNSuccessFull",
          respo,
          "error"
        ).then(() => {
          window.location.reload();
        });
      }
    }
  };
  req.open("POST", "SellerUnFollow.php?uid=" + uid, true);
  req.send(form);
}

// Persanal Follow List LOade

function PersFolloList(PersFolloList) {
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var respo = req.responseText;
      document.getElementById("userfollowloade").innerHTML = respo;
    }
  };
  req.open(
    "GET",
    "PersFolloListLoade.php?PersFolloList=" + PersFolloList,
    true
  );
  req.send();
}

// Persanal Follow List

function PersanalSelllerUnfoll(uid) {
  var sid = document.getElementById("persFollSel");
  var form = new FormData();
  form.append("sid", sid.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var respo = req.responseText;
      if (respo == "success") {
        SweetAlarerCorrectShow(
          "This seller was unfollowed",
          respo,
          "success"
        ).then(() => {
          window.location.reload();
        });
      } else {
        SweetAlarerCorrectShow("Unfollow failed", respo, "error").then(() => {
          window.location.reload();
        });
      }
    }
  };
  req.open("POST", "PersanolSellerUnFollow.php?uid=" + uid, true);
  req.send(form);
}

// User Profile Update

function UserProfileUpdate() {
  var uproid = document.getElementById("UprofileUserId");
  var ufname = document.getElementById("UserProFname");
  var ulname = document.getElementById("UserProLname");
  var uemail = document.getElementById("UserProEmail");
  var umobile = document.getElementById("UserProMobile");
  var uprovince = document.getElementById("UserProProvi");
  var udistrict = document.getElementById("UserProDis");
  var uprocity = document.getElementById("uprocity");
  var upcode = document.getElementById("UserProPcode");
  var uaddress = document.getElementById("UserProAddress");

  var form = new FormData();

  form.append("uproid", uproid.value);
  form.append("ufname", ufname.value);
  form.append("ulname", ulname.value);
  form.append("uemail", uemail.value);
  form.append("umobile", umobile.value);
  form.append("uprovince", uprovince.value);
  form.append("udistrict", udistrict.value);
  form.append("uprocity", uprocity.value);
  form.append("upcode", upcode.value);
  form.append("uaddress", uaddress.value);

  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var respo = req.responseText;
      if (respo == "success") {
        SweetAlarerCorrectShow(
          "Your profile update is successful",
          respo,
          "success"
        ).then(() => {
          window.location.reload();
        });
      } else {
        SweetAlarerErrorShow(
          "Your profile update is failed",
          respo,
          "error"
        ).then(() => {
          window.location.reload();
        });
      }
    }
  };
  req.open("POST", "UserProfileUpdate.php", true);
  req.send(form);
}

// User Profile image Change

function UserProfilePicture() {
  var UserImage = document.getElementById("userimg");
  var PreUserImage = document.getElementById("UserProImgTag");

  var url = window.URL.createObjectURL(UserImage.files[0]);
  PreUserImage.src = url;
}

// UserProfile Image Update

function UserProImgUpdate() {
  var userimg = document.getElementById("userimg");

  var form = new FormData();
  form.append("userimg", userimg.files[0]);

  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var resp = req.responseText;
      if (resp == "success") {
        SweetAlarerCorrectShow(
          "Your profile Photo update is successful",
          resp,
          "success"
        ).then(() => {
          window.location.reload();
        });
      } else {
        SweetAlarerErrorShow(
          "Your profile Photo update is Unsuccessful",
          resp,
          "error"
        );
      }
    }
  };
  req.open("POST", "UploadeUserImageProcess.php", true);
  req.send(form);
}

// User Account Delate

function UserRemoveAcc() {
  var uid = document.getElementById("UprofileUserId");
  var uemail = document.getElementById("UserProEmail");
  var form = new FormData();
  form.append("uid", uid.value);
  form.append("uemail", uemail.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var respo = req.responseText;
      if (respo == "success") {
        SweetAlarerCorrectShow(
          "Your account has been successfully deleted",
          respo,
          "success"
        ).then(() => {
          window.location = "home.php";
        });
      } else {
        SweetAlarerErrorShow(
          "Failed to delete your account",
          respo,
          "error"
        ).then(() => {
          window.location.reload();
        });
      }
    }
  };
  req.open("POST", "UserRemoveAccount.php", true);
  req.send(form);
}

// Add From To Cart in single Product

function AddToCart(stockid, uid) {
  var qty = document.getElementById("qty");
  var sinselid = document.getElementById("sinselid");
  var form = new FormData();
  form.append("sinselid", sinselid.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var respo = req.responseText;
      if (respo == "success") {
        SweetAlarerCorrectShow(
          "Successfully add product to cart.",
          respo,
          "success"
        ).then(() => {
          window.location.reload();
        });
      } else {
        SweetAlarerErrorShow(
          "Failed to add the product to the cart.",
          respo,
          "error"
        ).then(() => {
          window.location.reload();
        });
      }
    }
  };

  req.open(
    "POST",
    "AddToCartProcess.php?stockid=" +
      stockid +
      "&qty=" +
      qty.value +
      "&uid=" +
      uid,
    true
  );
  req.send(form);
}

// Remove From to Cart in Single Product

function RemoveToCart(stockid, uid) {
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var respo = req.responseText;
      if (respo == "success") {
        SweetAlarerCorrectShow(
          "Successfully remove product from cart.",
          respo,
          "success"
        ).then(() => {
          window.location.reload();
        });
      } else {
        SweetAlarerErrorShow(
          "unSuccessfully to remove products from cart.",
          respo,
          "error"
        ).then(() => {
          window.location.reload();
        });
      }
    }
  };

  req.open(
    "GET",
    "RemoveToCartProcess.php?stockid=" + stockid + "&uid=" + uid,
    true
  );
  req.send();
}

// Persenol Cart Loade

function CartListLoa() {
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var respo = req.responseText;
      document.getElementById("CartListProdArea").innerHTML = respo;
    }
  };
  req.open("GET", "LoadeCartProduct.php?CartListLoa=" + CartListLoa, true);
  req.send();
}

// Persenol Cart Delate

function PerRemoveFromCart(stockid, uid) {
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var respo = req.responseText;
      if (respo == "success") {
        SweetAlarerCorrectShow(
          "Successfully remove product from cart.",
          respo,
          "success"
        ).then(() => {
          window.location.reload();
        });
      } else {
        SweetAlarerErrorShow(
          "unSuccessfully to remove products from cart.",
          respo,
          "error"
        ).then(() => {
          window.location.reload();
        });
      }
    }
  };

  req.open(
    "GET",
    "RemoveToCartProcess.php?stockid=" + stockid + "&uid=" + uid,
    true
  );
  req.send();
}

// Persenol Qty Plus
function perPlusqty(cartid) {
  var qty = document.getElementById("qty-" + cartid);
  var newQty = parseInt(qty.value) + 1;

  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var resp = req.responseText;
      if (resp == "success") {
        window.location.reload();
      } else {
        SweetAlarerErrorShow("Warning", resp, "warning");
      }
    }
  };

  req.open(
    "GET",
    "UpdateCartqtyProcess.php?id=" + cartid + "&qty=" + newQty,
    true
  );
  req.send();
}
// Persenol Qty Min

function perMinqty(cartid) {
  var qtyE = document.getElementById("qty-" + cartid);
  var qty = parseInt(qtyE.value);

  if (qty <= 1) {
    SweetAlarerErrorShow("Warning", "Quantity must be least 1", "warning");
  } else {
    var newQty = qty - 1;

    var req = new XMLHttpRequest();
    req.onreadystatechange = function () {
      if (req.readyState == 4 && req.status == 200) {
        var resp = req.responseText;
        if (resp == "success") {
          window.location.reload();
        } else {
          SweetAlarerErrorShow("Error", resp, "error");
        }
      }
    };

    req.open(
      "GET",
      "updateCartQtyProcess.php?id=" + cartid + "&qty=" + newQty,
      true
    );
    req.send();
  }
}

// Cart Product Checkbx Status change

function ChangeCartStatus(cartid, status) {
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var resp = req.responseText;
      if (resp == "success") {
        window.location.reload();
      } else {
        alert(resp);
      }
    }
  };
  req.open("GET", "ChangeCartStatus.php?id=" + cartid + "&s=" + status, true);
  req.send();
}

// Check Out Process

function PerCheckOut() {
  var form = new FormData();
  form.append("cart", true);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var json = req.responseText;
      var resp = JSON.parse(json);
      if (resp.status == "success") {
        doCheckOut(resp.payement, "CheckoutProcess.php");
      } else {
        SweetAlarerErrorShow("Warning", resp.error, "warning");
      }
    }
  };
  req.open("POST", "PaymentProcess.php", true);
  req.send(form);
}

function doCheckOut(payement, url) {
  payhere.onCompleted = function onCompleted(orderId) {
    // showAlert("Success", "Payment completed. OrderID:" + orderId, "success");

    var form = new FormData();
    form.append("payement", JSON.stringify(payement));

    var req = new XMLHttpRequest();
    req.onreadystatechange = function () {
      if (req.readyState == 4 && req.status == 200) {
        var json = req.responseText;
        var resp = JSON.parse(json);
        if (resp.status == "success") {
          SweetAlarerCorrectShow("Success", "Order Success!", "success").then(
            () => {
              // Redirect to invoice
              window.location.reload();
            }
          );
        } else {
          SweetAlarerErrorShow("Error", resp.error, "error");
        }
      }
    };

    req.open("POST", url, true);
    req.send(form);
  };

  payhere.onDismissed = function onDismissed() {
    SweetAlarerErrorShow("Warning", "Payment dismissed", "warning");
  };

  payhere.onError = function onError(error) {
    SweetAlarerErrorShow("Error", "Error:" + error, "error");
  };

  payhere.startPayment(payement);
}

// Seller Profile Photo Update

function SelProImgUploade() {
  var shop_img = document.getElementById("shop_img");

  var form = new FormData();
  form.append("shop_img", shop_img.files[0]);

  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var resp = req.responseText;
      if (resp == "success") {
        SweetAlarerCorrectShow(
          "Your profile Photo update is successful",
          resp,
          "success"
        ).then(() => {
          window.location.reload();
        });
      } else {
        SweetAlarerErrorShow(
          "Your profile Photo update is Unsuccessful",
          resp,
          "error"
        );
      }
    }
  };
  req.open("POST", "UploadeSellerImageProcess.php", true);
  req.send(form);
}

// Buy Now Process

function BuyNow(stockid) {
  var qty = document.getElementById("qty");
  if (qty.value > 0) {
    var form = new FormData();
    form.append("cart", false);
    form.append("stockid", stockid);
    form.append("qty", qty.value);

    var req = new XMLHttpRequest();
    req.onreadystatechange = function () {
      if (req.readyState == 4 && req.status == 200) {
        var json = req.responseText;
        var resp = JSON.parse(json);
        if (resp.status == "success") {
          resp.payement.stock_id = stockid;
          resp.payement.qty = qty.value;

          doCheckOut(resp.payement, "BuyNowProcess.php");
        } else {
          SweetAlarerErrorShow("Warning", resp.error, "warning");
        }
      }
    };

    req.open("POST", "PaymentProcess.php", true);
    req.send(form);
  } else {
    SweetAlarerErrorShow(
      "Warning",
      "Quantity cannot be less than 1. Please enter a quantity.",
      "error"
    );
  }
}

// Order History Product Loade

function UseHisProLoa(OrderHis) {
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var respo = req.responseText;
      document.getElementById("orderhisArea").innerHTML = respo;
    }
  };
  req.open("GET", "LoadeOrderHiProduct.php?OrderHis=" + OrderHis, true);
  req.send();
}

// Invoice Print

function InvoPrint() {
  var orginalList = document.body.innerHTML;
  var PrintArea = document.getElementById("InvoicePrintArea");

  document.body.innerHTML = PrintArea.innerHTML;

  window.print();

  document.body.innerHTML = orginalList;
}

// Review Add

function sendreview() {
  var uid = document.getElementById("userid");
  var ucomm = document.getElementById("usercomme");
  var stid = document.getElementById("Stockid");
  var form = new FormData();
  form.append("uid", uid.value);
  form.append("ucomm", ucomm.value);
  form.append("stid", stid.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var respo = req.responseText;
      if (respo == "success") {
        SweetAlarerCorrectShow(
          "Your comment has been successfully submitted.",
          respo,
          "success"
        ).then(() => {
          window.location.reload();
        });
      } else {
        SweetAlarerErrorShow(
          "Your comment has been Unsuccessfully submitted.",
          respo,
          "error"
        );
      }
    }
  };
  req.open("POST", "ReviewAddProcess.php", true);
  req.send(form);
}

//  Review Loade

function SingleRiview(RewProdupage) {
  var stid = document.getElementById("Stockid");
  var form = new FormData();
  form.append("stid", stid.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var resp = req.responseText;
      document.getElementById("revieratingarea").innerHTML = resp;
    }
  };
  req.open("POST", "LoadeReviewProcess.php?RewProdupage=" + RewProdupage, true);
  req.send(form);
}

// WishList Add

function whishlisadd(stockid, uid) {
  var sinselid = document.getElementById("sinselid");
  var form = new FormData();
  form.append("sinselid", sinselid.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var respo = req.responseText;
      if (respo == "success") {
        SweetAlarerCorrectShow(
          "Successfully add product to WishList.",
          respo,
          "success"
        ).then(() => {
          window.location.reload();
        });
      } else {
        SweetAlarerErrorShow(
          "Failed to add the product to the WishList.",
          respo,
          "error"
        ).then(() => {
          window.location.reload();
        });
      }
    }
  };

  req.open(
    "POST",
    "AddToWiashListProcess.php?stockid=" +
      stockid +
      "&qty=" +
      qty.value +
      "&uid=" +
      uid,
    true
  );
  req.send(form);
}

// Remove From to WishList in Single Product

function rmwhishlisadd(stockid, uid) {
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var respo = req.responseText;
      if (respo == "success") {
        SweetAlarerCorrectShow(
          "Successfully remove product from Wishlists.",
          respo,
          "success"
        ).then(() => {
          window.location.reload();
        });
      } else {
        SweetAlarerErrorShow(
          "unSuccessfully to remove products from Wishlits.",
          respo,
          "error"
        ).then(() => {
          window.location.reload();
        });
      }
    }
  };

  req.open(
    "GET",
    "RemoveToWishListProcess.php?stockid=" + stockid + "&uid=" + uid,
    true
  );
  req.send();
}

// WishList Product Loade

function Wishloa(WIshPage) {
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var resp = req.responseText;
      document.getElementById("WishProData").innerHTML = resp;
    }
  };
  req.open("GET", "LoadeWishListProcess.php?WIshPage=" + WIshPage, true);
  req.send();
}

// Pers WishList Remove

function remvewish(stockid, uid) {
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var respo = req.responseText;
      if (respo == "success") {
        SweetAlarerCorrectShow(
          "Successfully remove product from Wishlists.",
          respo,
          "success"
        ).then(() => {
          window.location.reload();
        });
      } else {
        SweetAlarerErrorShow(
          "unSuccessfully to remove products from Wishlits.",
          respo,
          "error"
        ).then(() => {
          window.location.reload();
        });
      }
    }
  };

  req.open(
    "GET",
    "RemoveToWishListProcess.php?stockid=" + stockid + "&uid=" + uid,
    true
  );
  req.send();
}

// Seller Reports

function SellReported(uid, selid) {
  var message = document.getElementById("Reportex");
  var image = document.getElementById("reporimg");
  var form = new FormData();
  form.append("message", message.value);
  form.append("image", image.files[0]);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var respo = req.responseText;
      if (respo == "success") {
        SweetAlarerCorrectShow("success", respo, "success").then(() => {
          window.location.reload();
        });
      } else {
        SweetAlarerErrorShow("Error", respo, "error");
      }
    }
  };

  req.open(
    "POST",
    "SellerReportsProcess.php?selid=" + selid + "&uid=" + uid,
    true
  );
  req.send(form);
}

// Advance Search

function filterProd() {
  var cat = document.getElementById("AdCater");
  var bra = document.getElementById("AdBra");
  var col = document.getElementById("AdCol");
  var siz = document.getElementById("Adsiz");
  var ver = document.getElementById("AdVers");
  var minp = document.getElementById("AdMnP");
  var maxp = document.getElementById("AdMaxP");
  var form = new FormData();
  form.append("cat", cat.value);
  form.append("bra", bra.value);
  form.append("col", col.value);
  form.append("siz", siz.value);
  form.append("ver", ver.value);
  form.append("minp", minp.value);
  form.append("maxp", maxp.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var respo = req.responseText;
      document.getElementById("UseRSearchData").innerHTML = respo;
    }
  };

  req.open("POST", "AdvanceSearchProcess.php", true);
  req.send(form);
}

// Seller Order Products

function OrderProducts(id) {
  new bootstrap.Modal(document.getElementById("OrderModel")).show();
}

function OrderProdu(SellerOrderPage) {
  var SelProdectId = document.getElementById("SelProdectId");

  var form = new FormData();
  form.append("SelProdectId", SelProdectId.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var resp = req.responseText;
      document.getElementById("orderDetails").innerHTML = resp;
    }
  };
  req.open(
    "POST",
    "LoadeSellerOrderProductProcess.php?SellerOrderPage=" + SellerOrderPage,
    true
  );
  req.send(form);
}

// Delevery Status Changes

function ChangeDeleStatus(id, status) {
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var resp = req.responseText;
      if (resp == "success") {
        SweetAlarerCorrectShow("success", resp, "success").then(() => {
          window.location.reload();
        });
      } else {
        SweetAlarerErrorShow("Error", resp, "error");
      }
    }
  };
  req.open("GET", "ChangeDeleStatus.php?id=" + id + "&s=" + status, true);
  req.send();
}

// Chart User Loade

function userchart() {
  const ctx = document.getElementById("LoadeUse");
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var resp = req.responseText;
      // console.log(resp)
      var json = JSON.parse(resp);
      new Chart(ctx, {
        type: "doughnut",
        data: {
          labels: json.labels,
          datasets: [
            {
              label: "# of products",
              data: json.data,
              borderWidth: 1,
            },
          ],
        },
        options: {
          scales: {
            y: {
              beginAtZero: true,
            },
          },
        },
      });
    }
  };
  req.open("GET", "LoadeUserChart.php", true);
  req.send();
}
// Chart  Dete Loade

function DatePro() {
  const ctx = document.getElementById("LoadeDate");
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var resp = req.responseText;
      // console.log(resp)
      var json = JSON.parse(resp);
      new Chart(ctx, {
        type: "bar",
        data: {
          labels: json.labels,
          datasets: [
            {
              labels: "# of products",
              data: json.data,
              borderWidth: 1,
            },
          ],
        },
        options: {
          scales: {
            y: {
              beginAtZero: true,
            },
          },
        },
      });
    }
  };
  req.open("GET", "LoadeColorProductChart.php", true);
  req.send();
}

// Chart  Qty Loade

function qty() {
  const ctx = document.getElementById("LoadePrdoqty");
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var resp = req.responseText;
      var json = JSON.parse(resp);
      new Chart(ctx, {
        type: "line",
        data: {
          labels: json.labels,
          datasets: [
            {
              labels: "# of products",
              data: json.data,
              borderWidth: 1,
            },
          ],
        },
        options: {
          scales: {
            y: {
              beginAtZero: true,
            },
          },
          animations: {
            tension: {
              duration: 1000,
              easing: "linear",
              from: 1,
              to: 0,
              loop: true,
            },
          },
        },
      });
    }
  };
  req.open("GET", "LoadeQtyProductChart.php", true);
  req.send();
}
// Chart  Top Seller Loade

function TopSelle() {
  const ctx = document.getElementById("LoadeSelle");
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var resp = req.responseText;
      var json = JSON.parse(resp);
      new Chart(ctx, {
        type: "doughnut",
        data: {
          labels: json.labels,
          datasets: [
            {
              labels: "# of products",
              data: json.data,
              borderWidth: 1,
            },
          ],
        },
        options: {
          scales: {
            y: {
              beginAtZero: true,
            },
          },
        },
      });
    }
  };
  req.open("GET", "LoadeTopSellerChart.php", true);
  req.send();
}
// Chart Category  Loade

function LoadeCate() {
  const ctx = document.getElementById("LoadeCte");
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var resp = req.responseText;
      var json = JSON.parse(resp);
      new Chart(ctx, {
        type: "polarArea",
        data: {
          labels: json.labels,
          datasets: [
            {
              labels: "# of products",
              data: json.data,
              borderWidth: 1,
            },
          ],
        },
        options: {
          scales: {
            y: {
              beginAtZero: true,
            },
          },
        },
      });
    }
  };
  req.open("GET", "LoadeCateProChart.php", true);
  req.send();
}

// Chart Brands  Loade

function LoadeBrand() {
  const ctx = document.getElementById("LoadeBrands");
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var resp = req.responseText;
      var json = JSON.parse(resp);
      new Chart(ctx, {
        type: "bar",
        data: {
          labels: json.labels,
          datasets: [
            {
              labels: "# of products",
              data: json.data,
              borderWidth: 1,
            },
          ],
        },
        options: {
          scales: {
            y: {
              beginAtZero: true,
            },
          },
        },
      });
    }
  };
  req.open("GET", "LoadeBrandsProChart.php", true);
  req.send();
}

// Most Locations

function LoadeProvince() {
  const ctx = document.getElementById("LoadeProvi");
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var resp = req.responseText;
      var json = JSON.parse(resp);
      new Chart(ctx, {
        type: "bar",
        data: {
          labels: json.labels,
          datasets: [
            {
              labels: "# of products",
              data: json.data,
              borderWidth: 1,
            },
          ],
        },
        options: {
          scales: {
            y: {
              beginAtZero: true,
            },
          },
        },
      });
    }
  };
  req.open("GET", "LoadeMostLocaChart.php", true);
  req.send();
}

// Delevery Fee Update

// Western

function West() {
  var pwid = document.getElementById("westid");
  var pwname = document.getElementById("westnam");

  var form = new FormData();
  form.append("pwid", pwid.value);
  form.append("pwname", pwname.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var respo = req.responseText;
      if (respo == "success") {
        SweetAlarerCorrectShow("success", respo, "success").then(() => {
          window.location.reload();
        });
      } else {
        SweetAlarerErrorShow("Error", respo, "error");
      }
    }
  };

  req.open("POST", "DeleFee.php", true);
  req.send(form);
}
// Central

function Cntra() {
  var pwid = document.getElementById("centid");
  var pwname = document.getElementById("centnam");

  var form = new FormData();
  form.append("pwid", pwid.value);
  form.append("pwname", pwname.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var respo = req.responseText;
      if (respo == "success") {
        SweetAlarerCorrectShow("success", respo, "success").then(() => {
          window.location.reload();
        });
      } else {
        SweetAlarerErrorShow("Error", respo, "error");
      }
    }
  };

  req.open("POST", "DeleFee.php", true);
  req.send(form);
}
// Southern

function South() {
  var pwid = document.getElementById("soutid");
  var pwname = document.getElementById("soutnam");

  var form = new FormData();
  form.append("pwid", pwid.value);
  form.append("pwname", pwname.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var respo = req.responseText;
      if (respo == "success") {
        SweetAlarerCorrectShow("success", respo, "success").then(() => {
          window.location.reload();
        });
      } else {
        SweetAlarerErrorShow("Error", respo, "error");
      }
    }
  };

  req.open("POST", "DeleFee.php", true);
  req.send(form);
}
// North Western

function Nowest() {
  var pwid = document.getElementById("ntweid");
  var pwname = document.getElementById("ntwenam");

  var form = new FormData();
  form.append("pwid", pwid.value);
  form.append("pwname", pwname.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var respo = req.responseText;
      if (respo == "success") {
        SweetAlarerCorrectShow("success", respo, "success").then(() => {
          window.location.reload();
        });
      } else {
        SweetAlarerErrorShow("Error", respo, "error");
      }
    }
  };

  req.open("POST", "DeleFee.php", true);
  req.send(form);
}
// Sabaragamuwa

function suber() {
  var pwid = document.getElementById("subid");
  var pwname = document.getElementById("subnam");

  var form = new FormData();
  form.append("pwid", pwid.value);
  form.append("pwname", pwname.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var respo = req.responseText;
      if (respo == "success") {
        SweetAlarerCorrectShow("success", respo, "success").then(() => {
          window.location.reload();
        });
      } else {
        SweetAlarerErrorShow("Error", respo, "error");
      }
    }
  };

  req.open("POST", "DeleFee.php", true);
  req.send(form);
}
// Eastern

function East() {
  var pwid = document.getElementById("eastid");
  var pwname = document.getElementById("eastnam");

  var form = new FormData();
  form.append("pwid", pwid.value);
  form.append("pwname", pwname.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var respo = req.responseText;
      if (respo == "success") {
        SweetAlarerCorrectShow("success", respo, "success").then(() => {
          window.location.reload();
        });
      } else {
        SweetAlarerErrorShow("Error", respo, "error");
      }
    }
  };

  req.open("POST", "DeleFee.php", true);
  req.send(form);
}
// Uva

function Uva() {
  var pwid = document.getElementById("uvaid");
  var pwname = document.getElementById("uvanam");

  var form = new FormData();
  form.append("pwid", pwid.value);
  form.append("pwname", pwname.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var respo = req.responseText;
      if (respo == "success") {
        SweetAlarerCorrectShow("success", respo, "success").then(() => {
          window.location.reload();
        });
      } else {
        SweetAlarerErrorShow("Error", respo, "error");
      }
    }
  };

  req.open("POST", "DeleFee.php", true);
  req.send(form);
}
// North Central

function NoCentra() {
  var pwid = document.getElementById("ntceid");
  var pwname = document.getElementById("nycenam");

  var form = new FormData();
  form.append("pwid", pwid.value);
  form.append("pwname", pwname.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var respo = req.responseText;
      if (respo == "success") {
        SweetAlarerCorrectShow("success", respo, "success").then(() => {
          window.location.reload();
        });
      } else {
        SweetAlarerErrorShow("Error", respo, "error");
      }
    }
  };

  req.open("POST", "DeleFee.php", true);
  req.send(form);
}
// Northern

function North() {
  var pwid = document.getElementById("notid");
  var pwname = document.getElementById("notnam");

  var form = new FormData();
  form.append("pwid", pwid.value);
  form.append("pwname", pwname.value);
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var respo = req.responseText;
      if (respo == "success") {
        SweetAlarerCorrectShow("success", respo, "success").then(() => {
          window.location.reload();
        });
      } else {
        SweetAlarerErrorShow("Error", respo, "error");
      }
    }
  };

  req.open("POST", "DeleFee.php", true);
  req.send(form);
}

// Loade Reports Seller

function LoadeReSelle(Resellerpage) {
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var resp = req.responseText;
      document.getElementById("Repseldeta").innerHTML = resp;
    }
  };
  req.open(
    "GET",
    "LoadeReportsSellerProcess.php?Resellerpage=" + Resellerpage,
    true
  );
  req.send();
}

function DeleteResel(id) {
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var respo = req.responseText;
      var respo = req.responseText;
      if (respo == "success") {
        SweetAlarerCorrectShow("success", respo, "success").then(() => {
          window.location.reload();
        });
      } else {
        SweetAlarerErrorShow("Error", respo, "error");
      }
    }
  };
  req.open("GET", "DeleteReportsSellerProcess.php?id=" + id, true);
  req.send();
}

function sellerimgiew(id) {
  var req = new XMLHttpRequest();
  req.onreadystatechange = function () {
    if (req.readyState == 4 && req.status == 200) {
      var resp = req.responseText;
      document.getElementById("imgarea").innerHTML = resp;
      new bootstrap.Modal(document.getElementById("Rseimg")).show();
    }
  };
  req.open("GET", "LoadeReportsimgProcess.php?id=" + id, true);
  req.send();
}

// Messege -----------------------------------------------------------------------------------------------------------------------------------------------
// -------------------------------------------------------------------------------------------
