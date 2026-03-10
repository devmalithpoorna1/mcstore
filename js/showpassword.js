// Reset Password show

let newpw = document.getElementById("newpw");
let newshowto = document.getElementById("newshowto");

newshowto.onclick = function () {
  if (newpw.type === "password") {
    newpw.setAttribute("type", "text");
    newshowto.classList.add("hide");
  } else {
    newpw.setAttribute("type", "password");
  }
};

// comferm password show

let comshowto = document.getElementById("comshowto");
let comfermpw = document.getElementById("comfermpw");

comshowto.onclick = function () {
  if (comfermpw.type === "password") {
    comfermpw.setAttribute("type", "text");
    comshowto.classList.add("hide");
  } else {
    comfermpw.setAttribute("type", "password");
  }
};



