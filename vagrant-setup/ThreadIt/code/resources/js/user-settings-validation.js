var profileForm = document.getElementById("profile-form");
var passwordForm = document.getElementById("password-form");

var userPattern = /^[a-zA-Z0-9_]{3,20}$/;
var mailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
var passPattern = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;

if (profileForm) {
    profileForm.addEventListener("submit", function (e) {
        var user = profileForm.querySelector("input[name='username']");
        var mail = profileForm.querySelector("input[name='email']");
        var ok = true;

        user.setCustomValidity("");
        user.classList.remove("is-invalid");

        mail.setCustomValidity("");
        mail.classList.remove("is-invalid");

        var userName = user.value.trim();
        if (!userName) {
            user.setCustomValidity("Please enter a username.");
            user.classList.add("is-invalid");
            ok = false;
        } else if (!userPattern.test(userName)) {
            user.setCustomValidity("Username must be 3-20 characters and may only include letters, numbers, and underscores.");
            user.classList.add("is-invalid");
            ok = false;
        }

        var mailVal = mail.value.trim();
        if (!mailVal) {
            mail.setCustomValidity("Please enter an email address.");
            mail.classList.add("is-invalid");
            ok = false;
        } else if (!mailPattern.test(mailVal)) {
            mail.setCustomValidity("Please enter a valid email address.");
            mail.classList.add("is-invalid");
            ok = false;
        }

        if (!ok) {
            e.preventDefault();
            profileForm.reportValidity();
        }
    });
}

if (passwordForm) {
    passwordForm.addEventListener("submit", function (e) {
        var curr = passwordForm.querySelector("input[name='current_password']");
        var newP = passwordForm.querySelector("input[name='new_password']");
        var conf = passwordForm.querySelector("input[name='confirm_password']");
        var ok = true;

        curr.setCustomValidity("");
        curr.classList.remove("is-invalid");

        newP.setCustomValidity("");
        newP.classList.remove("is-invalid");

        conf.setCustomValidity("");
        conf.classList.remove("is-invalid");

        if (!curr.value.trim()) {
            curr.setCustomValidity("Please enter your current password.");
            curr.classList.add("is-invalid");
            ok = false;
        }

        if (!newP.value) {
            newP.setCustomValidity("Please enter a new password.");
            newP.classList.add("is-invalid");
            ok = false;
        } else if (!passPattern.test(newP.value)) {
            newP.setCustomValidity("New password must be at least 8 characters and include uppercase, lowercase, number, and special character.");
            newP.classList.add("is-invalid");
            ok = false;
        }

        if (!conf.value) {
            conf.setCustomValidity("Please confirm your new password.");
            conf.classList.add("is-invalid");
            ok = false;
        } else if (newP.value !== conf.value) {
            conf.setCustomValidity("Passwords do not match.");
            conf.classList.add("is-invalid");
            ok = false;
        }

        if (!ok) {
            e.preventDefault();
            passwordForm.reportValidity();
        }
    });
}
