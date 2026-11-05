var form = document.getElementById("login-form");
var userField = document.getElementById("username");
var passField = document.getElementById("password");

if (form) {
    form.addEventListener("submit", function (e) {
        var ok = true;
        
        userField.setCustomValidity("");
        userField.classList.remove("is-invalid");
        
        passField.setCustomValidity("");
        passField.classList.remove("is-invalid");
        
        if (!userField.value.trim()) {
            userField.setCustomValidity("Please enter your username or email.");
            userField.classList.add("is-invalid");
            ok = false;
        }
        
        if (!passField.value.trim()) {
            passField.setCustomValidity("Please enter your password.");
            passField.classList.add("is-invalid");
            ok = false;
        }
        
        if (!ok) {
            e.preventDefault();
            form.reportValidity();
        }
    });
    
    userField.addEventListener("input", function () {
        userField.setCustomValidity("");
        userField.classList.remove("is-invalid");
    });
    
    passField.addEventListener("input", function () {
        passField.setCustomValidity("");
        passField.classList.remove("is-invalid");
    });
}
