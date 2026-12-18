const container = document.getElementById('container');
document.getElementById('signUp').addEventListener('click', () => {
    container.classList.add("right-panel-active");
});
document.getElementById('signIn').addEventListener('click', () => {
    container.classList.remove("right-panel-active");
});

function handleRoleChange() {
    const role = document.getElementById("role").value;
    if (!role) {
        document.getElementById("role_password").value = "";
        return;
    }
    const enteredPassword = prompt(`Enter The Roll Name In Capital Word:`);
    document.getElementById("role_password").value = enteredPassword || "";
}

if (authConfig.openSignup) {
    container.classList.add("right-panel-active");
} else {
    container.classList.remove("right-panel-active");
}

if (authConfig.errorMessage !== "") {
    Swal.fire({
        icon: 'error',
        title: 'Oops...',
        text: authConfig.errorMessage,
        confirmButtonColor: '#d33'
    });
} else if (authConfig.successMessage !== "") {
    Swal.fire({
        icon: 'success',
        title: 'Success',
        text: authConfig.successMessage,
        confirmButtonColor: '#3085d6'
    });
}

function togglePassword(fieldId, element) {
    const input = document.getElementById(fieldId);
    if (input.type === "password") {
        input.type = "text";
        element.innerText = "Hide";
    } else {
        input.type = "password";
        element.innerText = "Show";
    }
}

document.getElementById('needHelp').addEventListener('click', function(e) {
    e.preventDefault();

    Swal.fire({
        icon: 'info',
        title: 'Login Help',
        text: 'If you are facing issues logging in, you can reset your password.',
        showCancelButton: true,
        confirmButtonText: 'Ok',
        cancelButtonText: 'Forgot Password',
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33'
    }).then((result) => {
        if (result.dismiss === Swal.DismissReason.cancel) {
            // Forgot Password button click hone par
            window.location.href = "forgot_password.php";
        }
    });
});

document.addEventListener("contextmenu", (e) => e.preventDefault());

document.addEventListener("keydown", (e) => {
    if (
        e.key === "F12" ||
        (e.ctrlKey && e.shiftKey && ["I", "J", "C"].includes(e.key)) ||
        (e.ctrlKey && ["U", "S"].includes(e.key))
    ) {
        e.preventDefault();
        alert("This action is disabled!");
    }
});

function preventBack() {
    window.history.pushState(null, "", window.location.href);
    window.onpopstate = function() {
        window.history.pushState(null, "", window.location.href);
        alert("Back navigation is disabled!");
    };
}

window.onload = preventBack;