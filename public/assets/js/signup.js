// Checks the sign up form before it is sent. The server checks everything again.
const signupForm = document.querySelector("#signup-form");

signupForm.addEventListener("submit", (event) => {
    const password = document.querySelector("#signup-password").value;
    const confirmPassword = document.querySelector("#confirm-password").value;
    const termsCheckbox = document.querySelector("#terms-checkbox");

    if (password !== confirmPassword) {
        event.preventDefault();
        alert("Passwords do not match!");
        return;
    }

    if (!termsCheckbox.checked) {
        event.preventDefault();
        alert("Please agree to the Terms & Conditions.");
    }
});
