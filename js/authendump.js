document.addEventListener("DOMContentLoaded", function() {
    const form = document.querySelector("form");
    const usernameInput = document.getElementById("username");
    const passwordInput = document.getElementById("password");

    form.addEventListener("submit", function(event) {
        // Prevent form submission
        event.preventDefault();

        // Check if both fields are filled
        if (usernameInput.value.trim() === "" || passwordInput.value.trim() === "") {
            alert("Please enter both username and password.");
        } else {
            // Proceed with form submission (e.g., authenticate the user)
            alert("Authenticated!"); // Replace this with actual login logic
            // form.submit(); // Uncomment if you want to allow form submission after validation
            window.location.href = "home.html";
        }
    });
});
