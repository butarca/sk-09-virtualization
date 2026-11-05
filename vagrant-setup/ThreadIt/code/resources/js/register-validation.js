var form = document.getElementById("register-form");
var user = document.getElementById("username");
var mail = document.getElementById("email");
var pass = document.getElementById("password");

var userRegex = /^[a-zA-Z0-9_]{3,20}$/;
var emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
var passRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;

if (form) {
    form.addEventListener("submit", function (e) {
        var isValid = true;
        
        user.setCustomValidity("");
        user.classList.remove("is-invalid");
        
        mail.setCustomValidity("");
        mail.classList.remove("is-invalid");
        
        pass.setCustomValidity("");
        pass.classList.remove("is-invalid");
        
        var userName = user.value.trim();
        if (!userName) {
            user.setCustomValidity("Please enter a username.");
            user.classList.add("is-invalid");
            isValid = false;
        } else if (!userRegex.test(userName)) {
            user.setCustomValidity("Username must be 3-20 characters and may only include letters, numbers, and underscores.");
            user.classList.add("is-invalid");
            isValid = false;
        }
        
        var email = mail.value.trim();
        if (!email) {
            mail.setCustomValidity("Please enter an email address.");
            mail.classList.add("is-invalid");
            isValid = false;
        } else if (!emailRegex.test(email)) {
            mail.setCustomValidity("Please enter a valid email address.");
            mail.classList.add("is-invalid");
            isValid = false;
        }
        
        var password = pass.value;
        if (!password) {
            pass.setCustomValidity("Please enter a password.");
            pass.classList.add("is-invalid");
            isValid = false;
        } else if (!passRegex.test(password)) {
            pass.setCustomValidity("Password must be at least 8 characters and include uppercase, lowercase, number, and special character.");
            pass.classList.add("is-invalid");
            isValid = false;
        }
        
        if (!isValid) {
            e.preventDefault();
            form.reportValidity();
        }
    });
    
    user.addEventListener("input", function () {
        user.setCustomValidity("");
        user.classList.remove("is-invalid");
    });
    
    mail.addEventListener("input", function () {
        mail.setCustomValidity("");
        mail.classList.remove("is-invalid");
    });
    
    pass.addEventListener("input", function () {
        pass.setCustomValidity("");
        pass.classList.remove("is-invalid");
    });
}
