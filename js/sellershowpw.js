// Seller Signin Password show

let sellersuppasshow = document.getElementById("sellersuppasshow");
let sepassword = document.getElementById("sepassword");

sellersuppasshow.onclick = function(){
  if(sepassword.type === "password"){
    sepassword.setAttribute("type", "text");
    sellersuppasshow.classList.add("hide");
  }else{
    sepassword.setAttribute("type", "password");
  }
}

