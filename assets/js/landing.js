document.addEventListener("DOMContentLoaded", function () {
    var body = document.body;
    var formPopup = document.querySelector(".form-popup");
    var overlay = document.querySelector(".blur-bg-overlay");
    var openLoginBtns = document.querySelectorAll("[data-open-auth='login']");
    var openSignupBtns = document.querySelectorAll("[data-open-auth='signup']");
    var closeBtn = document.querySelector(".form-popup .close-btn");
    var switchLinks = document.querySelectorAll(".bottom-link a");

    function openModal(mode) {
        if (!formPopup) return;
        if (mode === "signup") {
            formPopup.classList.add("show-signup");
        } else {
            formPopup.classList.remove("show-signup");
        }
        body.classList.add("show-popup");
    }

    function closeModal() {
        body.classList.remove("show-popup");
    }

    openLoginBtns.forEach(function (btn) {
        btn.addEventListener("click", function () { openModal("login"); });
    });

    openSignupBtns.forEach(function (btn) {
        btn.addEventListener("click", function () { openModal("signup"); });
    });

    if (closeBtn) closeBtn.addEventListener("click", closeModal);
    if (overlay) overlay.addEventListener("click", closeModal);

    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape") closeModal();
    });

    switchLinks.forEach(function (link) {
        link.addEventListener("click", function (e) {
            e.preventDefault();
            if (!formPopup) return;
            formPopup.classList.toggle("show-signup", link.id === "signup-link");
        });
    });

    // Auto-open modal when server returned a validation error or flash message
    var initialMode = body.getAttribute("data-open-modal");
    if (initialMode === "login" || initialMode === "signup") {
        openModal(initialMode);
    }
});
