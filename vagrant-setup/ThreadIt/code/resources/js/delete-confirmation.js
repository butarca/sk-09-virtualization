var forms = document.querySelectorAll("form.confirm-delete");

forms.forEach(function (form) {
    form.addEventListener("submit", function (e) {
        var msg = form.getAttribute("data-confirm");
        if (!msg) {
            msg = "Are you sure you want to delete this item?";
        }
        
        if (!confirm(msg)) {
            e.preventDefault();
        }
    });
});