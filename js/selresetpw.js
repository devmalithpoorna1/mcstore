// Reset Seller Password show

let selnewshowto = document.getElementById("selnewshowto");
let selnewpw = document.getElementById("selnewpw");

selnewshowto.onclick = function () {
  if (selnewpw.type === "password") {
    selnewpw.setAttribute("type", "text");
    selnewshowto.classList.add("hide");
  } else {
    selnewpw.setAttribute("type", "password");
  }
};

// Seller comferm password show

let selcomshowto = document.getElementById("selcomshowto");
let selcomfermpw = document.getElementById("selcomfermpw");

selcomshowto.onclick = function () {
  if (selcomfermpw.type === "password") {
    selcomfermpw.setAttribute("type", "text");
    selcomshowto.classList.add("hide");
  } else {
    selcomfermpw.setAttribute("type", "password");
  }
};
