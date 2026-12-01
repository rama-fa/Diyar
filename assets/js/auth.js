/* DIYAR | دِيار — Client-side behaviour for auth pages
   1) Form validation (register + login)  
   2) Swap animation between login.php and register.php
   */

document.addEventListener("DOMContentLoaded", function () {

    // ---------- 1) Rules (must match the PHP rules) ----------
    const NAME_PATTERN  = /^[\p{L}\s]{2,100}$/u;
    const EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const PASSWORD_MAX  = 64;

    const PASSWORD_RULES = {
        length: (value) => value.length >= 8,
        upper:  (value) => /[A-Z]/.test(value),
        lower:  (value) => /[a-z]/.test(value),
        digit:  (value) => /[0-9]/.test(value),
        symbol: (value) => /[^A-Za-z0-9]/.test(value),
    };

    // ---------- 2) Shared helpers ----------
    function showError(input, message) {
        const errorBox = document.getElementById(input.id + "-error");
        input.classList.add("is-invalid");
        input.setAttribute("aria-invalid", "true");
        if (errorBox) {
            errorBox.textContent = message;
        }
    }

    function clearError(input) {
        const errorBox = document.getElementById(input.id + "-error");
        input.classList.remove("is-invalid");
        input.removeAttribute("aria-invalid");
        if (errorBox) {
            errorBox.textContent = "";
        }
    }

    function passwordIsStrong(value) {
        return Object.values(PASSWORD_RULES).every((rule) => rule(value));
    }

    // Shared email check (used by both forms)
    function checkEmail(input) {
        const value = input.value.trim();
        if (value === "") return "الرجاء إدخال البريد الإلكتروني.";
        if (value.length > 255 || !EMAIL_PATTERN.test(value)) return "صيغة البريد الإلكتروني غير صحيحة.";
        return "";
    }

    // Run the validator of one field and show / clear its message
    function validateField(input, validators) {
        const message = validators[input.name]();
        if (message !== "") {
            showError(input, message);
            return false;
        }
        clearError(input);
        return true;
    }

    // Connect a form to its validators: blur, live re-check, and submit
    function setupForm(form, inputs, validators) {
        inputs.forEach(function (input) {
            input.addEventListener("blur", function () {
                if (input.value !== "") {
                    validateField(input, validators);
                }
            });
            input.addEventListener("input", function () {
                if (input.classList.contains("is-invalid")) {
                    validateField(input, validators);
                }
            });
        });

        form.addEventListener("submit", function (e) {
            let firstInvalid = null;
            inputs.forEach(function (input) {
                if (!validateField(input, validators) && firstInvalid === null) {
                    firstInvalid = input;
                }
            });
            if (firstInvalid !== null) {
                e.preventDefault();
                firstInvalid.focus();
            }
        });
    }

    // ---------- 3) Register form ----------
    const registerForm = document.getElementById("register-form");

    if (registerForm) {
        const nameInput     = document.getElementById("name");
        const emailInput    = document.getElementById("email");
        const passwordInput = document.getElementById("password");
        const confirmInput  = document.getElementById("confirm_password");
        const ruleItems     = document.querySelectorAll("#password-rules li");

        const validators = {
            name: function () {
                const value = nameInput.value.trim();
                if (value === "") return "الرجاء إدخال الاسم.";
                if (!NAME_PATTERN.test(value)) return "الاسم من 2 إلى 100 حرف، بدون أرقام أو رموز.";
                return "";
            },
            email: function () {
                return checkEmail(emailInput);
            },
            password: function () {
                const value = passwordInput.value;
                if (value === "") return "الرجاء إدخال كلمة المرور.";
                if (value.length > PASSWORD_MAX) return "كلمة المرور طويلة جدًا (الحد الأقصى 64 حرفًا).";
                if (!passwordIsStrong(value)) return "كلمة المرور لا تحقق جميع الشروط.";
                return "";
            },
            confirm_password: function () {
                const value = confirmInput.value;
                if (value === "") return "الرجاء تأكيد كلمة المرور.";
                if (value !== passwordInput.value) return "كلمتا المرور غير متطابقتين.";
                return "";
            },
        };

        // Live password checklist: tick each rule while the user types
        passwordInput.addEventListener("input", function () {
            const value = passwordInput.value;
            ruleItems.forEach(function (item) {
                const rule = PASSWORD_RULES[item.dataset.rule];
                item.classList.toggle("is-met", rule(value));
            });
            if (confirmInput.value !== "") {
                validateField(confirmInput, validators);
            }
        });

        setupForm(registerForm, [nameInput, emailInput, passwordInput, confirmInput], validators);
    }

    // ---------- 4) Login form ----------
    const loginForm = document.getElementById("login-form");

    if (loginForm) {
        const emailInput    = document.getElementById("email");
        const passwordInput = document.getElementById("password");

        const validators = {
            email: function () {
                return checkEmail(emailInput);
            },
            password: function () {
                if (passwordInput.value === "") return "الرجاء إدخال كلمة المرور.";
                return "";
            },
        };

        setupForm(loginForm, [emailInput, passwordInput], validators);
    }

    // ---------- 5) Swap animation when moving between login and register ----------
    const stage      = document.querySelector(".auth-stage");
    const switchLink = document.querySelector(".auth-switch-link");

    if (stage && switchLink) {
        switchLink.addEventListener("click", function (e) {
            const isDesktop    = window.matchMedia("(min-width: 769px)").matches;
            const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
            const newTab       = e.ctrlKey || e.metaKey || e.shiftKey;

            // Phones, reduced motion, or "open in new tab": behave like a normal link
            if (!isDesktop || reduceMotion || newTab) {
                return;
            }

            e.preventDefault();
            stage.classList.add("is-leaving");          // CSS moves both boxes to the centre

            const target = switchLink.href;
            setTimeout(function () {
                window.location.href = target;          // then open the other page
            }, 450);                                    
        });

        // If the user comes back with the browser's Back button, undo the animation
        window.addEventListener("pageshow", function (e) {
            if (e.persisted) {
                stage.classList.remove("is-leaving");
            }
        });
    }
});