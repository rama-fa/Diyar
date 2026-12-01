/* DIYAR | دِيار — Client-side validation for auth forms */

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

    // ---------- 2) Helpers ----------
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

    // ---------- 3) Register form ----------
    const registerForm = document.getElementById("register-form");

    if (registerForm) {
        const nameInput     = document.getElementById("name");
        const emailInput    = document.getElementById("email");
        const passwordInput = document.getElementById("password");
        const confirmInput  = document.getElementById("confirm_password");
        const ruleItems     = document.querySelectorAll("#password-rules li");
        const inputs        = [nameInput, emailInput, passwordInput, confirmInput];

        // Each function returns an error message, or "" when the value is valid
        const validators = {
            name: function () {
                const value = nameInput.value.trim();
                if (value === "") return "الرجاء إدخال الاسم.";
                if (!NAME_PATTERN.test(value)) return "الاسم من 2 إلى 100 حرف، بدون أرقام أو رموز.";
                return "";
            },
            email: function () {
                const value = emailInput.value.trim();
                if (value === "") return "الرجاء إدخال البريد الإلكتروني.";
                if (value.length > 255 || !EMAIL_PATTERN.test(value)) return "صيغة البريد الإلكتروني غير صحيحة.";
                return "";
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

        function validateField(input) {
            const message = validators[input.name]();
            if (message !== "") {
                showError(input, message);
                return false;
            }
            clearError(input);
            return true;
        }

        // Live password checklist: tick each rule while the user types
        passwordInput.addEventListener("input", function () {
            const value = passwordInput.value;
            ruleItems.forEach(function (item) {
                const rule = PASSWORD_RULES[item.dataset.rule];
                item.classList.toggle("is-met", rule(value));
            });
            if (confirmInput.value !== "") {
                validateField(confirmInput);
            }
        });

        // Check a field when the user leaves it, and re-check while fixing an error
        inputs.forEach(function (input) {
            input.addEventListener("blur", function () {
                if (input.value !== "") {
                    validateField(input);
                }
            });
            input.addEventListener("input", function () {
                if (input.classList.contains("is-invalid")) {
                    validateField(input);
                }
            });
        });

        // Final check before sending the form to the server
        registerForm.addEventListener("submit", function (e) {
            let firstInvalid = null;
            inputs.forEach(function (input) {
                if (!validateField(input) && firstInvalid === null) {
                    firstInvalid = input;
                }
            });
            if (firstInvalid !== null) {
                e.preventDefault();
                firstInvalid.focus();
            }
        });
    }
});