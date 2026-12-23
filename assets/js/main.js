/* =========================================
   CAMPUS NOTICE BOARD SYSTEM
   main.js
   Frontend UI Interactions
========================================= */

document.addEventListener("DOMContentLoaded", function () {

    /* =====================================
       1. MOBILE SIDEBAR
    ===================================== */

    const sidebar = document.querySelector(".sidebar");
    const menuToggle = document.querySelector(".menu-toggle");
    const sidebarOverlay = document.querySelector(".sidebar-overlay");

    function openSidebar() {
        sidebar?.classList.add("active");
        sidebarOverlay?.classList.add("active");
        document.body.classList.add("sidebar-open");
    }

    function closeSidebar() {
        sidebar?.classList.remove("active");
        sidebarOverlay?.classList.remove("active");
        document.body.classList.remove("sidebar-open");
    }

    menuToggle?.addEventListener("click", function () {
        sidebar?.classList.contains("active")
            ? closeSidebar()
            : openSidebar();
    });

    sidebarOverlay?.addEventListener("click", closeSidebar);


    /* =====================================
       2. ACTIVE SIDEBAR LINK
    ===================================== */

    const currentPage = window.location.pathname
        .split("/")
        .pop()
        .toLowerCase();

    document.querySelectorAll(".sidebar a").forEach(link => {
        const href = link.getAttribute("href");

        if (!href) return;

        const linkPage = href
            .split("/")
            .pop()
            .split("?")[0]
            .toLowerCase();

        if (linkPage === currentPage) {
            link.classList.add("active");
        }
    });


    /* =====================================
       3. DROPDOWN MENUS
    ===================================== */

    document.querySelectorAll("[data-dropdown-toggle]")
        .forEach(button => {

            button.addEventListener("click", function (event) {
                event.stopPropagation();

                const dropdownId =
                    button.getAttribute("data-dropdown-toggle");

                const dropdown = document.getElementById(dropdownId);

                if (!dropdown) return;

                const isOpen = dropdown.classList.contains("show");

                document.querySelectorAll(".dropdown-menu.show")
                    .forEach(menu => menu.classList.remove("show"));

                if (!isOpen) {
                    dropdown.classList.add("show");
                }
            });
        });

    document.addEventListener("click", function () {
        document.querySelectorAll(".dropdown-menu.show")
            .forEach(menu => menu.classList.remove("show"));
    });


    /* =====================================
       4. SHOW / HIDE PASSWORD
    ===================================== */

    document.querySelectorAll("[data-password-toggle]")
        .forEach(button => {

            button.addEventListener("click", function () {
                const inputId =
                    button.getAttribute("data-password-toggle");

                const passwordInput = document.getElementById(inputId);

                if (!passwordInput) return;

                const isPassword =
                    passwordInput.type === "password";

                passwordInput.type = isPassword ? "text" : "password";
                button.textContent = isPassword ? "Hide" : "Show";
            });
        });


    /* =====================================
       5. DELETE CONFIRMATION
    ===================================== */

    document.querySelectorAll("[data-confirm]")
        .forEach(element => {

            element.addEventListener("click", function (event) {
                const message =
                    element.getAttribute("data-confirm") ||
                    "Are you sure you want to continue?";

                if (!confirm(message)) {
                    event.preventDefault();
                }
            });
        });


    /* =====================================
       6. DISMISS ALERT MESSAGES
    ===================================== */

    document.querySelectorAll(".alert-close")
        .forEach(button => {

            button.addEventListener("click", function () {
                button.closest(".alert")?.remove();
            });
        });


    /* =====================================
       7. FORM VALIDATION
    ===================================== */

    document.querySelectorAll("form[data-validate]")
        .forEach(form => {

            form.addEventListener("submit", function (event) {
                const password =
                    form.querySelector('[name="password"]');

                const confirmPassword =
                    form.querySelector('[name="confirm_password"]');

                if (
                    password &&
                    confirmPassword &&
                    password.value !== confirmPassword.value
                ) {
                    event.preventDefault();
                    alert("Passwords do not match.");
                    confirmPassword.focus();
                    return;
                }

                if (!form.checkValidity()) {
                    event.preventDefault();
                    form.reportValidity();
                }
            });
        });


    /* =====================================
       8. CHARACTER COUNTER
    ===================================== */

    document.querySelectorAll("[data-character-count]")
        .forEach(input => {

            const counterId =
                input.getAttribute("data-character-count");

            const counter = document.getElementById(counterId);

            if (!counter) return;

            function updateCounter() {
                counter.textContent =
                    `${input.value.length} characters`;
            }

            input.addEventListener("input", updateCounter);
            updateCounter();
        });


    /* =====================================
       9. CLEAR SEARCH INPUT
    ===================================== */

    document.querySelectorAll("[data-search-clear]")
        .forEach(button => {

            button.addEventListener("click", function () {
                const inputId =
                    button.getAttribute("data-search-clear");

                const searchInput = document.getElementById(inputId);

                if (!searchInput) return;

                searchInput.value = "";
                searchInput.focus();

                searchInput.dispatchEvent(
                    new Event("input", { bubbles: true })
                );
            });
        });


    /* =====================================
       10. SELECT ALL CHECKBOXES
    ===================================== */

    document.querySelectorAll("[data-select-all]")
        .forEach(selectAll => {

            selectAll.addEventListener("change", function () {
                const group =
                    selectAll.getAttribute("data-select-all");

                document.querySelectorAll(
                    `[data-select-item="${group}"]`
                ).forEach(checkbox => {
                    checkbox.checked = selectAll.checked;
                });
            });
        });


    /* =====================================
       11. CLOSE SIDEBAR AFTER NAVIGATION
    ===================================== */

    document.querySelectorAll(".sidebar a")
        .forEach(link => {
            link.addEventListener("click", closeSidebar);
        });


    /* =====================================
       12. AUTOMATIC CURRENT YEAR
    ===================================== */

    document.querySelectorAll(".current-year")
        .forEach(element => {
            element.textContent = new Date().getFullYear();
        });


    console.log("CNBS main.js loaded successfully.");

});
