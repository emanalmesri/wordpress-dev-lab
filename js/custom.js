document.addEventListener("DOMContentLoaded", function () {

    const button = document.createElement("button");

    button.textContent = "↑";
    button.id = "scroll-top";
    button.setAttribute("aria-label", "Nach oben scrollen");

    document.body.appendChild(button);

    window.addEventListener("scroll", function () {
        button.classList.toggle("visible", window.scrollY > 300);
    });

    button.addEventListener("click", function () {
        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });
    });

});