// Admin Signin Password show

let adpwshoto = document.getElementById("adpwshoto");
let AdPassword = document.getElementById("AdPassword");

adpwshoto.onclick = function(){
  if(AdPassword.type === "password"){
    AdPassword.setAttribute("type", "text");
    adpwshoto.classList.add("hide");
  }else{
    AdPassword.setAttribute("type", "password");
  }
}