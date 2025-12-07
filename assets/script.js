function validateLogin() {
    let email = document.getElementById("email").value.trim();
    let pass = document.getElementById("password").value.trim();

    if (email === "" || pass === "") {
        // We avoid using alert() and rely on PHP/Bootstrap error messages
        // or better client-side feedback in the HTML form itself.
        console.error("Client-side validation failed: Email and Password are required");
        // For now, let the PHP handle the server-side error message display.
        // We will remove the onsubmit event from login.php later, or use it for better UI feedback.
        return true; // Allowing PHP to handle the full process for simplicity
    }
    return true;
}
// Function to toggle sidebar visibility on mobile
function toggleSidebar() {
    const sidebar = document.querySelector('.sidebar');
    sidebar.classList.toggle('show');
}