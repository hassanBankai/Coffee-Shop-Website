// Show or hide the password on the login page
document.addEventListener("DOMContentLoaded", () => {
    const passwordInput = document.querySelector("#login-password");
    const toggleButton = document.querySelector(".password-toggle");

    // Nothing to do on pages without the password field
    if (!passwordInput || !toggleButton) return;

    toggleButton.addEventListener("click", () => {
        const isHidden = passwordInput.type === "password";

        passwordInput.type = isHidden ? "text" : "password";

        // Keep the button state and label correct for screen readers
        toggleButton.setAttribute("aria-pressed", String(isHidden));
        toggleButton.setAttribute("aria-label", isHidden ? "Hide password" : "Show password");
    });
});
