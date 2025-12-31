const loginForm = document.getElementById("login-form");
const message = document.getElementById("login-message");
const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

loginForm.addEventListener("submit", (event) => {
    event.preventDefault();

    const formData = new FormData(loginForm);
    formData.append('csrf_token', csrfToken);

   fetch("../api/auth.php", { 
    method: "POST",
    body: formData
    })
    .then(response => response.json())
    .then(data => {
        message.textContent = data.message;

        if (data.success) {
            window.location.href = "./index.php";
        }
    })
    .catch(error => console.error(error));
})