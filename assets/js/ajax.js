/* =========================================
   CAMPUS NOTICE BOARD SYSTEM
   ajax.js
   Frontend and PHP Backend Communication
========================================= */

const CNBSAjax = {

    /* =====================================
       1. MAIN REQUEST FUNCTION
    ===================================== */

    async request(url, options = {}) {

        try {
            const headers = {
                "Accept": "application/json",
                ...options.headers
            };

            // Add CSRF token if the PHP application provides one.
            const csrfToken = document.querySelector(
                'meta[name="csrf-token"]'
            )?.getAttribute("content");

            if (csrfToken) {
                headers["X-CSRF-Token"] = csrfToken;
            }

            const config = {
                method: options.method || "GET",
                headers: headers,
                credentials: "same-origin"
            };

            // Support JSON and FormData requests.
            if (options.body instanceof FormData) {
                config.body = options.body;
            } else if (options.body !== undefined) {
                headers["Content-Type"] = "application/json";
                config.body = JSON.stringify(options.body);
            }

            const response = await fetch(url, config);

            // Read response as text first so empty responses are supported.
            const responseText = await response.text();

            let result = null;

            if (responseText) {
                try {
                    result = JSON.parse(responseText);
                } catch {
                    throw new Error(
                        "The server returned an invalid JSON response."
                    );
                }
            }

            if (!response.ok) {
                throw new Error(
                    result?.message ||
                    `Request failed with status ${response.status}.`
                );
            }

            if (result && result.success === false) {
                throw new Error(
                    result.message || "The request was unsuccessful."
                );
            }

            return result;

        } catch (error) {
            console.error("CNBS AJAX Error:", error);
            throw error;
        }
    },


    /* =====================================
       2. GET REQUEST
       Retrieve data from PHP
    ===================================== */

    get(url) {
        return this.request(url, {
            method: "GET"
        });
    },


    /* =====================================
       3. POST REQUEST
       Submit new information
    ===================================== */

    post(url, data) {
        return this.request(url, {
            method: "POST",
            body: data
        });
    },


    /* =====================================
       4. PUT REQUEST
       Update existing information
    ===================================== */

    put(url, data) {
        return this.request(url, {
            method: "PUT",
            body: data
        });
    },


    /* =====================================
       5. DELETE REQUEST
       Delete existing information
    ===================================== */

    delete(url) {
        return this.request(url, {
            method: "DELETE"
        });
    },


    /* =====================================
       6. FORM DATA REQUEST
       Supports file uploads
    ===================================== */

    upload(url, formData, method = "POST") {
        return this.request(url, {
            method: method,
            body: formData
        });
    }

};


/* =========================================
   7. MAKE AJAX AVAILABLE GLOBALLY
========================================= */

window.CNBSAjax = CNBSAjax;

console.log("CNBS ajax.js loaded successfully.");
