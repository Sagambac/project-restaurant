/* ==========================================================================
   Saffron & Stone Bistro - Client-Side Interactivity & Validation (js/script.js)
   ========================================================================== */

document.addEventListener("DOMContentLoaded", function () {
    // 1. Mobile Navigation Toggle
    const mobileToggle = document.getElementById("mobileToggle");
    const mainNav = document.getElementById("mainNav");

    if (mobileToggle && mainNav) {
        mobileToggle.addEventListener("click", function () {
            const isOpen = mainNav.classList.toggle("open");
            mobileToggle.setAttribute("aria-expanded", isOpen ? "true" : "false");
        });

        // Close mobile menu when clicking outside
        document.addEventListener("click", function (event) {
            if (!mainNav.contains(event.target) && !mobileToggle.contains(event.target)) {
                mainNav.classList.remove("open");
                mobileToggle.setAttribute("aria-expanded", "false");
            }
        });
    }

    // 2. Interactive Menu Category Filter & Live Search (menu.php)
    const filterButtons = document.querySelectorAll(".filter-btn");
    const menuSearch = document.getElementById("menuSearch");
    const menuCards = document.querySelectorAll("#menuGrid .menu-card");
    const menuCount = document.getElementById("menuCount");
    const noMenuResults = document.getElementById("noMenuResults");
    const resetFiltersBtn = document.getElementById("resetFiltersBtn");

    let activeCategory = "all";

    function filterMenuItems() {
        if (!menuCards.length) return;

        const searchTerm = menuSearch ? menuSearch.value.trim().toLowerCase() : "";
        let visibleCount = 0;

        menuCards.forEach(function (card) {
            const cardCat = (card.getAttribute("data-category") || "").toLowerCase();
            const cardName = (card.getAttribute("data-name") || "").toLowerCase();
            const cardDesc = (card.getAttribute("data-desc") || "").toLowerCase();

            const matchesCategory = activeCategory === "all" || cardCat === activeCategory;
            const matchesSearch =
                searchTerm === "" ||
                cardName.includes(searchTerm) ||
                cardDesc.includes(searchTerm) ||
                cardCat.includes(searchTerm);

            if (matchesCategory && matchesSearch) {
                card.style.display = "flex";
                visibleCount++;
            } else {
                card.style.display = "none";
            }
        });

        if (menuCount) {
            menuCount.textContent =
                "Showing " + visibleCount + (visibleCount === 1 ? " dish" : " dishes");
        }

        if (noMenuResults) {
            noMenuResults.style.display = visibleCount === 0 ? "block" : "none";
        }
    }

    if (filterButtons.length > 0) {
        filterButtons.forEach(function (btn) {
            btn.addEventListener("click", function () {
                filterButtons.forEach(function (b) {
                    b.classList.remove("active");
                });
                btn.classList.add("active");
                activeCategory = (btn.getAttribute("data-category") || "all").toLowerCase();
                filterMenuItems();
            });
        });
    }

    if (menuSearch) {
        menuSearch.addEventListener("input", filterMenuItems);
    }

    if (resetFiltersBtn) {
        resetFiltersBtn.addEventListener("click", function () {
            activeCategory = "all";
            if (menuSearch) menuSearch.value = "";
            filterButtons.forEach(function (b) {
                b.classList.toggle("active", b.getAttribute("data-category") === "all");
            });
            filterMenuItems();
        });
    }

    // Helper functions for form field validation
    function setFieldError(inputEl, errorEl, message) {
        if (inputEl) inputEl.classList.add("input-invalid");
        if (errorEl) errorEl.textContent = message;
    }

    function clearFieldError(inputEl, errorEl) {
        if (inputEl) inputEl.classList.remove("input-invalid");
        if (errorEl) errorEl.textContent = "";
    }

    function isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    // 3. Client-Side Validation for Table Reservation Form (reservation.php)
    const reservationForm = document.getElementById("reservationForm");
    if (reservationForm) {
        reservationForm.addEventListener("submit", function (event) {
            let isValid = true;

            const nameInput = document.getElementById("customer_name");
            const emailInput = document.getElementById("email");
            const phoneInput = document.getElementById("phone");
            const dateInput = document.getElementById("reservation_date");
            const timeInput = document.getElementById("reservation_time");
            const guestsInput = document.getElementById("guests");

            const errName = document.getElementById("err_customer_name");
            const errEmail = document.getElementById("err_email");
            const errPhone = document.getElementById("err_phone");
            const errDate = document.getElementById("err_reservation_date");
            const errTime = document.getElementById("err_reservation_time");
            const errGuests = document.getElementById("err_guests");

            // Full Name
            if (!nameInput || nameInput.value.trim().length < 2) {
                setFieldError(nameInput, errName, "Please enter your full name (at least 2 characters).");
                isValid = false;
            } else {
                clearFieldError(nameInput, errName);
            }

            // Email
            if (!emailInput || !isValidEmail(emailInput.value.trim())) {
                setFieldError(emailInput, errEmail, "Please enter a valid email address.");
                isValid = false;
            } else {
                clearFieldError(emailInput, errEmail);
            }

            // Phone
            const phoneVal = phoneInput ? phoneInput.value.trim() : "";
            if (!/^[0-9+\-\s()]{7,20}$/.test(phoneVal)) {
                setFieldError(phoneInput, errPhone, "Please enter a valid telephone number (7 to 20 digits).");
                isValid = false;
            } else {
                clearFieldError(phoneInput, errPhone);
            }

            // Date
            const todayStr = new Date().toISOString().split("T")[0];
            if (!dateInput || dateInput.value === "") {
                setFieldError(dateInput, errDate, "Please select a reservation date.");
                isValid = false;
            } else if (dateInput.value < todayStr) {
                setFieldError(dateInput, errDate, "Reservation date cannot be in the past.");
                isValid = false;
            } else {
                clearFieldError(dateInput, errDate);
            }

            // Time
            if (!timeInput || timeInput.value === "") {
                setFieldError(timeInput, errTime, "Please select a reservation time.");
                isValid = false;
            } else {
                clearFieldError(timeInput, errTime);
            }

            // Guests
            const guestsNum = guestsInput ? parseInt(guestsInput.value, 10) : 0;
            if (isNaN(guestsNum) || guestsNum < 1 || guestsNum > 20) {
                setFieldError(guestsInput, errGuests, "Number of guests must be between 1 and 20.");
                isValid = false;
            } else {
                clearFieldError(guestsInput, errGuests);
            }

            if (!isValid) {
                event.preventDefault();
            }
        });
    }

    // 4. Client-Side Validation for Contact Form (contact.php)
    const contactForm = document.getElementById("contactForm");
    if (contactForm) {
        contactForm.addEventListener("submit", function (event) {
            let isValid = true;

            const nameInput = document.getElementById("contact_name");
            const emailInput = document.getElementById("contact_email");
            const subjectInput = document.getElementById("subject");
            const messageInput = document.getElementById("message");

            const errName = document.getElementById("err_contact_name");
            const errEmail = document.getElementById("err_contact_email");
            const errSubject = document.getElementById("err_subject");
            const errMessage = document.getElementById("err_message");

            if (!nameInput || nameInput.value.trim().length < 2) {
                setFieldError(nameInput, errName, "Please enter your full name (at least 2 characters).");
                isValid = false;
            } else {
                clearFieldError(nameInput, errName);
            }

            if (!emailInput || !isValidEmail(emailInput.value.trim())) {
                setFieldError(emailInput, errEmail, "Please enter a valid email address.");
                isValid = false;
            } else {
                clearFieldError(emailInput, errEmail);
            }

            if (!subjectInput || subjectInput.value.trim().length < 3) {
                setFieldError(subjectInput, errSubject, "Please enter a subject (at least 3 characters).");
                isValid = false;
            } else {
                clearFieldError(subjectInput, errSubject);
            }

            if (!messageInput || messageInput.value.trim().length < 10) {
                setFieldError(messageInput, errMessage, "Please enter a message (at least 10 characters).");
                isValid = false;
            } else {
                clearFieldError(messageInput, errMessage);
            }

            if (!isValid) {
                event.preventDefault();
            }
        });
    }

    // 5. Interactive Online Ordering Cart & Checkout Validation (order.php)
    const orderForm = document.getElementById("orderForm");
    const cartItemsContainer = document.getElementById("cartItemsContainer");
    const cartTotalDisplay = document.getElementById("cartTotalDisplay");
    const cartPayload = document.getElementById("cartPayload");
    const addButtons = document.querySelectorAll(".add-to-cart-btn");
    const orderTypeSelect = document.getElementById("order_type");
    const addressGroup = document.getElementById("addressGroup");

    if (orderForm && cartItemsContainer) {
        const catalog = {};
        document.querySelectorAll(".order-item-row").forEach(function (row) {
            const id = parseInt(row.getAttribute("data-id"), 10);
            const imgEl = row.querySelector("img");
            catalog[id] = {
                id: id,
                name: row.getAttribute("data-name"),
                price: parseFloat(row.getAttribute("data-price")),
                image: imgEl ? imgEl.getAttribute("src") : "images/hero_banner.jpg"
            };
        });

        let cart = {};
        try {
            const saved = localStorage.getItem("ssb_cart");
            if (saved) cart = JSON.parse(saved) || {};
        } catch (e) {
            cart = {};
        }

        const preselectInput = document.getElementById("preselectItemId");
        const preId = preselectInput ? parseInt(preselectInput.value, 10) : 0;
        if (preId && catalog[preId]) {
            cart[preId] = (cart[preId] || 0) + 1;
        }

        function saveAndRenderCart() {
            try {
                localStorage.setItem("ssb_cart", JSON.stringify(cart));
            } catch (e) {}

            const entries = Object.keys(cart)
                .map(function (idStr) {
                    const id = parseInt(idStr, 10);
                    return catalog[id] ? { item: catalog[id], qty: cart[id] } : null;
                })
                .filter(Boolean);

            if (entries.length === 0) {
                cartItemsContainer.innerHTML = '<p class="text-muted">Your cart is empty. Add dishes from the menu.</p>';
                cartTotalDisplay.textContent = "$0.00";
                cartPayload.value = "[]";
                return;
            }

            let total = 0;
            let html = "";
            const payloadArr = [];

            entries.forEach(function (entry) {
                const sub = entry.item.price * entry.qty;
                total += sub;
                payloadArr.push({ id: entry.item.id, qty: entry.qty });
                html +=
                    '<div class="cart-line">' +
                    '<img src="' + entry.item.image + '" alt="' + entry.item.name + '" class="cart-thumb">' +
                    '<div style="flex:1;"><strong>' + entry.item.name + '</strong><br><small>$' + entry.item.price.toFixed(2) + ' each</small></div>' +
                    '<div class="cart-qty-controls">' +
                    '<button type="button" class="qty-btn" data-action="dec" data-id="' + entry.item.id + '">-</button>' +
                    '<span><strong>' + entry.qty + '</strong></span>' +
                    '<button type="button" class="qty-btn" data-action="inc" data-id="' + entry.item.id + '">+</button>' +
                    '</div>' +
                    '<div><strong>$' + sub.toFixed(2) + '</strong></div>' +
                    '</div>';
            });

            cartItemsContainer.innerHTML = html;
            cartTotalDisplay.textContent = "$" + total.toFixed(2);
            cartPayload.value = JSON.stringify(payloadArr);
        }

        addButtons.forEach(function (btn) {
            btn.addEventListener("click", function () {
                const id = parseInt(btn.getAttribute("data-id"), 10);
                if (catalog[id]) {
                    cart[id] = (cart[id] || 0) + 1;
                    saveAndRenderCart();
                }
            });
        });

        cartItemsContainer.addEventListener("click", function (event) {
            const btn = event.target.closest(".qty-btn");
            if (!btn) return;
            const id = parseInt(btn.getAttribute("data-id"), 10);
            const action = btn.getAttribute("data-action");
            if (!cart[id]) return;

            if (action === "inc") {
                cart[id] += 1;
            } else if (action === "dec") {
                cart[id] -= 1;
                if (cart[id] <= 0) delete cart[id];
            }
            saveAndRenderCart();
        });

        if (orderTypeSelect && addressGroup) {
            function toggleAddress() {
                addressGroup.style.display = orderTypeSelect.value === "Delivery" ? "block" : "none";
            }
            orderTypeSelect.addEventListener("change", toggleAddress);
            toggleAddress();
        }

        orderForm.addEventListener("submit", function (event) {
            let valid = true;
            const nameEl = document.getElementById("order_customer_name");
            const phoneEl = document.getElementById("order_phone");
            const addrEl = document.getElementById("delivery_address");

            const errName = document.getElementById("err_order_name");
            const errPhone = document.getElementById("err_order_phone");
            const errAddr = document.getElementById("err_order_address");

            if (!nameEl || nameEl.value.trim().length < 2) {
                setFieldError(nameEl, errName, "Please enter your full name.");
                valid = false;
            } else {
                clearFieldError(nameEl, errName);
            }

            if (!phoneEl || !/^[0-9+\-\s()]{7,20}$/.test(phoneEl.value.trim())) {
                setFieldError(phoneEl, errPhone, "Please enter a valid phone number.");
                valid = false;
            } else {
                clearFieldError(phoneEl, errPhone);
            }

            if (orderTypeSelect && orderTypeSelect.value === "Delivery" && (!addrEl || addrEl.value.trim().length < 4)) {
                setFieldError(addrEl, errAddr, "Please enter your delivery address.");
                valid = false;
            } else {
                clearFieldError(addrEl, errAddr);
            }

            if (cartPayload.value === "[]" || cartPayload.value === "") {
                alert("Please add at least one dish to your order cart first.");
                valid = false;
            }

            if (!valid) {
                event.preventDefault();
            } else {
                try { localStorage.removeItem("ssb_cart"); } catch (e) {}
            }
        });

        saveAndRenderCart();
    }

});
