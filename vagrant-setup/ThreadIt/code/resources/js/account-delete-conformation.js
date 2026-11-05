var deleteBtn = document.getElementById("delete-account");

if (deleteBtn) {
    deleteBtn.addEventListener("click", function (e) {
        var sure = confirm("Are you sure you want to delete your account? This action cannot be undone.");
        if (!sure) {
            e.preventDefault();
        }
    });
}