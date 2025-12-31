const logout = document.getElementById("logout-btn");
const usersList = document.getElementById("userList");
const createForm = document.getElementById("create-form");

const updateDiv = document.querySelector(".update-form-div");
updateDiv.style.display = "none";

const updateForm = document.getElementById("update-form");
const updateId = document.getElementById("update-id");
const updateName = document.getElementById("update-name");
const updateEmail = document.getElementById("update-email");
const updatePassword = document.getElementById("update-password");
const cancelUpdateBtn = document.getElementById("cancel-update");

const message = document.querySelector(".message-div");
const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

logout.addEventListener("click", () => {
    fetch("../api/logout.php")
    .then(response => response.json())
    .then(() => {
        window.location.href = "./login.php";
    });
})

function renderUsers() {
    usersList.innerHTML = "";

    fetch("../api/users.php")
        .then(response => response.json())
        .then(results => {
            results.forEach(result => {
                const li = document.createElement("li");
                li.textContent = `ID: ${result.id} Nom: ${result.name} Email: ${result.email} ${result.role}`;

                // delete button
                const btnDelete = document.createElement("button");
                btnDelete.textContent = "Supprimer";
                btnDelete.addEventListener("click", () => {
                    deleteUser(result.id);
                });
                li.appendChild(btnDelete);

                // update button
                const btnUpdate = document.createElement("button");
                btnUpdate.textContent = "Modifier";
                btnUpdate.addEventListener("click", () => {
                    updateId.value = result.id;
                    updateName.value = result.name;
                    updateEmail.value = result.email ?? "";
                    updatePassword.value = "";
                    updateDiv.style.display = "flex";
                    message.textContent = "";
                });
                li.appendChild(btnUpdate);

                usersList.appendChild(li);
            });
        })
        .catch(error => console.error("Erreur :", error));
}

function deleteUser(id) {
    const formData = new FormData();
    formData.append("deleteUser", id);
    formData.append('csrf_token', csrfToken);


    fetch("../api/users.php", {
        method: "POST",
        body: formData
    })
        .then(response => response.json())
        .then(data => {
            message.textContent = data.message;
            if (data.success) {
                renderUsers();
            }
        })
        .catch(error => console.error("Erreur lors de la suppression :", error));
}

updateForm.addEventListener("submit", (event) => {
    event.preventDefault();

    const formData = new FormData(updateForm);
    formData.append("updateUser", updateId.value);
    formData.append('csrf_token', csrfToken);

    fetch("../api/users.php", {
        method: "POST",
        body: formData
    })
        .then(response => response.json())
        .then(data => {
            message.textContent = data.message;
            if (data.success) {
                updateForm.reset();
                updateDiv.style.display = "none";
                renderUsers();
            }
        })
        .catch(error => console.error("Erreur de mise à jour :", error));
});

cancelUpdateBtn.addEventListener("click", () => {
    updateForm.reset();
    updateDiv.style.display = "none";
    message.textContent = "Modification annulée";
});

createForm.addEventListener("submit", (event) => {
    event.preventDefault();

    const formData = new FormData(createForm);
    formData.append('csrf_token', csrfToken);

    fetch("../api/users.php", {
        method: "POST",
        body: formData
    })
        .then(response => response.json())
        .then(data => {
            message.textContent = data.message;
            if (data.success) {
                createForm.reset();
                renderUsers();
            }
        })
        .catch(error => console.error("Erreur lors de la création :", error));
});

renderUsers();
