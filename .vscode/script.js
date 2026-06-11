window.addEventListener("load", function () {

    document.getElementById("loader").style.display = "none";

});

const menuBtn = document.getElementById("menu-btn");

menuBtn.addEventListener("click", function () {

    const navbar = document.getElementById("navbar");

    if (navbar.style.display === "flex") {

        navbar.style.display = "none";

    } else {

        navbar.style.display = "flex";
        navbar.style.flexDirection = "column";
    }

});