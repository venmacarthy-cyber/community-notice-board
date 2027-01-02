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
    const menuToggle = document.querySelector(".menu-btn");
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

/* =========================================
   CNBS - COMMENT SYSTEM
========================================= */

document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById("commentForm");
    const input = document.getElementById("commentInput");
    const message = document.getElementById("commentMessage");
    const commentsList = document.getElementById("commentsList");

    if (!form || !input || !commentsList) return;

    // Change this to match your actual PHP endpoint.
    const endpoint = form.dataset.endpoint || "includes/comments.php";


    function showMessage(text, type = "success") {

        if (!message) return;

        message.textContent = text;
        message.className = "comment-message " + type;

    }


    // CREATE COMMENT
    form.addEventListener("submit", async function (event) {

        event.preventDefault();

        const comment = input.value.trim();

        if (!comment) {
            showMessage("Please enter a comment.", "error");
            return;
        }

        const submitButton = form.querySelector(
            'button[type="submit"]'
        );

        if (submitButton) {
            submitButton.disabled = true;
            submitButton.textContent = "Submitting...";
        }

        try {

            const result = await CNBSAjax.post(endpoint, {
                action: "create",
                comment: comment
            });

            // Add returned comment to the page.
           if (result.comment && result.comment.id) {
               addComment(result.comment);} 
          else {
              throw new Error("Invalid comment response from server.");
               }

            input.value = "";

            showMessage(
                result.message || "Comment submitted successfully."
            );

        } catch (error) {

            showMessage(error.message, "error");

        } finally {

            if (submitButton) {
                submitButton.disabled = false;
                submitButton.textContent = "Post";
            }

        }

    });
    
// DISPLAY COMMENT

function addComment(comment) {
    const card = document.createElement("div");
    card.className = "comment comment-card";
    card.dataset.commentId = comment.id;

    // Profile initials
    const avatar = document.createElement("div");
    avatar.className = "comment-avatar";
    avatar.textContent = comment.initials || "U";

    // Comment details
    const details = document.createElement("div");
    details.className = "comment-details";

    // Username
    const author = document.createElement("strong");
    author.className = "comment-author";
    author.textContent = comment.author || "User";

    // Date and time
    const dateRow = document.createElement("div");
    dateRow.className = "comment-date-row";

    const date = document.createElement("span");
    date.className = "comment-date";
    date.textContent = comment.date || "";

    // Edit and Delete buttons
    const actions = document.createElement("div");
    actions.className = "comment-actions";

    if (comment.can_edit) {
        const editButton = document.createElement("button");
        editButton.type = "button";
        editButton.className = "edit-comment";
        editButton.textContent = "Edit";
        actions.appendChild(editButton);
    }

    if (comment.can_delete) {
        const deleteButton = document.createElement("button");
        deleteButton.type = "button";
        deleteButton.className = "delete-comment";
        deleteButton.textContent = "Delete";
        actions.appendChild(deleteButton);
    }

    // Put buttons alongside the date
    dateRow.append(date, actions);

    // Comment text
    const content = document.createElement("p");
    content.className = "comment-text";
    content.textContent = comment.comment || "";

    // Arrange everything
    details.append(author, dateRow, content);
    card.append(avatar, details);

    commentsList.appendChild(card);
}

    // LOAD EXISTING COMMENTS
    async function loadComments() {

        try {

            const result = await CNBSAjax.get(endpoint);

            if (!Array.isArray(result?.comments)) {
                throw new Error("Invalid comments response.");
            }

            commentsList.replaceChildren();

            // Server sends oldest first; prepend puts newest on top.
            result.comments.forEach(comment => {

                addComment(comment);

            });

        } catch (error) {

            console.error("Unable to load comments:", error);

            showMessage(
                "Unable to load existing comments.",
                "error"
            );

        }

    }

    // Load comments automatically when the notice page opens.
    loadComments();



    // EDIT AND DELETE COMMENT
    commentsList.addEventListener("click", async function (event) {

        const card = event.target.closest(".comment-card");

        if (!card) return;

        const commentId = card.dataset.commentId;

        // EDIT COMMENT
        if (event.target.classList.contains("edit-comment")) {

            const paragraph = card.querySelector(".comment-text");

            const updatedComment = prompt(
                "Edit your comment:",
                paragraph.textContent
            );

            if (updatedComment === null) return;

            if (!updatedComment.trim()) {
                alert("Comment cannot be empty.");
                return;
            }

            try {

                const result = await CNBSAjax.post(endpoint, {
                    action: "update",
                    id: commentId,
                    comment: updatedComment.trim()
                });

                paragraph.textContent =
                    result.comment?.comment || updatedComment.trim();

                showMessage(
                    result.message || "Comment updated successfully."
                );

            } catch (error) {

                showMessage(error.message, "error");

            }

        }


        // DELETE COMMENT
        if (event.target.classList.contains("delete-comment")) {

            if (!confirm("Are you sure you want to delete this comment?")) {
                return;
            }

            try {

                const result = await CNBSAjax.post(endpoint, {
                    action: "delete",
                    id: commentId
                });

                card.remove();

                showMessage(
                    result.message || "Comment deleted successfully."
                );

            } catch (error) {

                showMessage(error.message, "error");

            }

        }

    });


    console.log("CNBS Comment System loaded.");

});

/* =========================================
   CNBS - SEARCH AND FILTER
========================================= */

document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById("searchForm");
    const results = document.getElementById("searchResults");
    const noResults = document.getElementById("noResults");

    if (!form || !results) return;

    // Change this to match your actual PHP endpoint.
    const endpoint = form.dataset.endpoint || "includes/search.php";


    form.addEventListener("submit", async function (event) {

        event.preventDefault();

        const keyword = document.getElementById(
            "searchKeyword"
        )?.value.trim() || "";

        const category = document.getElementById(
            "categoryFilter"
        )?.value || "";

        const date = document.getElementById(
            "dateFilter"
        )?.value || "";

        const type = document.getElementById(
            "typeFilter"
        )?.value || "";

        results.textContent = "Searching...";

        if (noResults) {
            noResults.hidden = true;
        }

        try {

            const params = new URLSearchParams({
                keyword: keyword,
                category: category,
                date: date,
                type: type
            });

            const data = await CNBSAjax.get(
                endpoint + "?" + params.toString()
            );

            displayResults(data.notices || []);

        } catch (error) {

            results.textContent = error.message;

        }

    });


    // DISPLAY SEARCH RESULTS
    function displayResults(notices) {

        results.replaceChildren();

        if (notices.length === 0) {

            if (noResults) {
                noResults.hidden = false;
            } else {
                results.textContent = "No notices found.";
            }

            return;
        }

        if (noResults) {
            noResults.hidden = true;
        }

        notices.forEach(notice => {

            const card = document.createElement("div");
            card.className = "notice-card";

            const title = document.createElement("h3");
            title.textContent = notice.title || "Untitled Notice";

            const description = document.createElement("p");
            description.textContent = notice.description || "";

            const category = document.createElement("span");
            category.textContent = notice.category || "";

            const date = document.createElement("small");
            date.textContent = notice.date || "";

            const link = document.createElement("a");
            link.textContent = "View Notice";

            // Use a URL returned by your own PHP endpoint.
            if (notice.url) {
                link.href = notice.url;
            }

            card.append(title, description, category, date, link);

            results.appendChild(card);

        });

    }


    // CLEAR FILTERS
    const clearButton = document.getElementById("clearSearch");

    if (clearButton) {

        clearButton.addEventListener("click", function () {

            form.reset();
            results.replaceChildren();

            if (noResults) {
                noResults.hidden = true;
            }

        });

    }


    console.log("CNBS Search System loaded.");

});

/* =========================================
   CNBS - ADMIN DASHBOARD
========================================= */

document.addEventListener("DOMContentLoaded", function () {

    // Change this to match your actual PHP endpoint.
    const endpoint = document.body.dataset.adminEndpoint || "../includes/admin-actions.php";


    // ADMIN ACTION BUTTONS
    document.querySelectorAll("[data-admin-action]").forEach(button => {

        button.addEventListener("click", async function () {

            const action = button.dataset.adminAction;
            const id = button.dataset.id;

            if (!id) {
                alert("Missing record ID.");
                return;
            }

            const messages = {
                approve: "Approve this notice?",
                archive: "Archive this notice?",
                delete: "Are you sure you want to delete this record?",
                deleteUser: "Delete this user?",
                deleteComment: "Delete this comment?"
            };

            if (!confirm(messages[action] || "Confirm this action?")) {
                return;
            }

            button.disabled = true;

            const originalText = button.textContent;
            button.textContent = "Processing...";

            try {

                const result = await CNBSAjax.post(endpoint, {
                    action: action,
                    id: id
                });

                alert(result.message || "Action completed successfully.");

                // Remove deleted or archived records from the table.
                if (
                    action === "delete" ||
                    action === "deleteUser" ||
                    action === "deleteComment" ||
                    action === "archive"
                ) {

                    button.closest("tr")?.remove();

                }

                // Reload to show updated dashboard statistics.
                if (action === "approve") {
                    window.location.reload();
                }

            } catch (error) {

                alert(error.message);

                button.disabled = false;
                button.textContent = originalText;

            }

        });

    });


    // UPDATE USER ROLE
    document.querySelectorAll("[data-role-update]").forEach(select => {

        select.addEventListener("change", async function () {

            const userId = select.dataset.userId;
            const newRole = select.value;

            if (!userId) {
                alert("Missing user ID.");
                return;
            }

            try {

                const result = await CNBSAjax.post(endpoint, {
                    action: "updateRole",
                    id: userId,
                    role: newRole
                });

                alert(result.message || "User role updated.");

            } catch (error) {

                alert(error.message);

            }

        });

    });


    // ADMIN TABLE SEARCH
    document.querySelectorAll("[data-table-search]").forEach(input => {

        input.addEventListener("input", function () {

            const tableSelector = input.dataset.tableSearch;
            const table = document.querySelector(tableSelector);

            if (!table) return;

            const searchText = input.value.toLowerCase();

            table.querySelectorAll("tbody tr").forEach(row => {

                const rowText = row.textContent.toLowerCase();

                row.hidden = !rowText.includes(searchText);

            });

        });

    });


    console.log("CNBS Admin JavaScript loaded.");

});

const profileUpload = document.getElementById('profileUpload');

if (profileUpload) {
    profileUpload.addEventListener('change', function () {
        const file = this.files[0];

        if (file) {
            const reader = new FileReader();

            reader.onload = function (e) {
                const picture = document.querySelector(
                    '.profile-placeholder'
                );

                picture.innerHTML = '';

                const img = document.createElement('img');
                img.src = e.target.result;
                img.alt = 'Profile Picture';

                picture.appendChild(img);
            };

            reader.readAsDataURL(file);
        }
    });
}

// FUNCTIONAL CALENDAR
    

document.addEventListener("DOMContentLoaded", function () {

    // Automatically get today's date
    let currentDate = new Date();

    const monthElement = document.getElementById("calendar-month");
    const calendarGrid = document.getElementById("calendar-grid");
    const previousButton = document.getElementById("prev-month");
    const nextButton = document.getElementById("next-month");
    const selectedDateText = document.getElementById("selected-date");

    if (!monthElement || !calendarGrid ||
        !previousButton || !nextButton || !selectedDateText) {
        return;
    }

    function displayCalendar() {

        const year = currentDate.getFullYear();
        const month = currentDate.getMonth();

        // Display month and year
        monthElement.textContent = currentDate.toLocaleDateString(
            "en-US",
            {
                month: "long",
                year: "numeric"
            }
        );

        calendarGrid.innerHTML = "";

        // Weekday headings
        const weekdays = [
            "Sun", "Mon", "Tue", "Wed",
            "Thu", "Fri", "Sat"
        ];

        weekdays.forEach(day => {
            const heading = document.createElement("span");
            heading.textContent = day;
            heading.classList.add("weekday");
            calendarGrid.appendChild(heading);
        });

        // Find first weekday of the month
        const firstDay = new Date(year, month, 1).getDay();

        // Find total days in the month
        const totalDays = new Date(year, month + 1, 0).getDate();

        // Empty spaces before the first date
        for (let i = 0; i < firstDay; i++) {
            const empty = document.createElement("span");
            empty.classList.add("empty-day");
            calendarGrid.appendChild(empty);
        }

        // Generate every date
        const today = new Date();

        for (let day = 1; day <= totalDays; day++) {

            const dateButton = document.createElement("button");

            dateButton.type = "button";
            dateButton.textContent = day;
            dateButton.classList.add("calendar-day");

            // Check whether this is today's date
            const isToday =
                day === today.getDate() &&
                month === today.getMonth() &&
                year === today.getFullYear();

            if (isToday) {
                dateButton.classList.add("today");
            }

            // Make every date clickable - select a date range
dateButton.addEventListener("click", function () {

    const clickedDate = new Date(year, month, day);

    const formattedDate =
        year + "-" +
        String(month + 1).padStart(2, "0") + "-" +
        String(day).padStart(2, "0");

    const fromInput = document.getElementById("from-date");
    const toInput = document.getElementById("to-date");

    // First click: select starting date
    if (!fromInput.value || toInput.value) {

        fromInput.value = formattedDate;
        toInput.value = "";

    } else {

        // Second click: select ending date
        if (formattedDate < fromInput.value) {
            toInput.value = fromInput.value;
            fromInput.value = formattedDate;
        } else {
            toInput.value = formattedDate;
        }
    }

    // Display selected dates
    const selectedDateText =
        document.getElementById("selected-date");

    if (toInput.value) {

        selectedDateText.textContent =
            "From: " + fromInput.value +
            " | To: " + toInput.value;

    } else {

        selectedDateText.textContent =
            "Starting date: " + fromInput.value +
            " | Now select an ending date.";
    }

    // Highlight selected dates
    document.querySelectorAll(".calendar-day")
        .forEach(button => {
            button.classList.remove("selected");
        });

    dateButton.classList.add("selected");

});

            calendarGrid.appendChild(dateButton);
        }
    }

    // Previous month
    previousButton.addEventListener("click", function () {
        currentDate.setMonth(currentDate.getMonth() - 1);
        displayCalendar();
    });

    // Next month
    nextButton.addEventListener("click", function () {
        currentDate.setMonth(currentDate.getMonth() + 1);
        displayCalendar();
    });

    // Show calendar immediately
    displayCalendar();

});

document.addEventListener("DOMContentLoaded", function () {
    const topbarSearch = document.querySelector(".topbar-search");

    if (!topbarSearch) return;

    topbarSearch.addEventListener("submit", function (event) {
        // Allow normal form submission when Enter or Search is pressed.
    });
});
document.addEventListener("DOMContentLoaded", function () {
    const viewAllButton = document.getElementById("viewAllNotices");

    if (!viewAllButton) return;

    viewAllButton.addEventListener("click", function () {
        document.querySelectorAll(".extra-notice").forEach(notice => {
            notice.style.display = "flex";
        });

        viewAllButton.style.display = "none";
    });
});
// Global Sidebar Toggle
document.addEventListener('DOMContentLoaded', function () {

    const menuBtn = document.querySelector('.menu-btn');
    const sidebar = document.querySelector('.sidebar');
    const mainContent = document.querySelector('.main-content');

    if (!menuBtn || !sidebar || !mainContent) {
        return;
    }

    menuBtn.addEventListener('click', function () {

        if (sidebar.style.display === 'none') {
            sidebar.style.display = '';
            mainContent.style.width = '';
            menuBtn.setAttribute('aria-expanded', 'true');

        } else {
            sidebar.style.display = 'none';
            mainContent.style.width = '100%';
            menuBtn.setAttribute('aria-expanded', 'false');
        }

    });

});