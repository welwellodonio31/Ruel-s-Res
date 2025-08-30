<?php
session_start();
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php"); // redirect if already logged in
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"> <!-- Font Awesome -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">

<div class="card shadow-lg border-0 p-4 rounded-4" style="width: 380px; background: #ffffff;">
    <h3 class="text-center mb-4 fw-bold text-primary"><i class="fa-solid fa-right-to-bracket fa-bounce me-2"></i>Welcome Back</h3>
    <p class="text-center text-muted mb-4">Login to continue</p>

    <div id="alertBox"></div>
    <form id="loginForm">
        <!-- Username Field -->
        <div class="mb-3 input-group">
            <span class="input-group-text bg-primary text-white border-0 rounded-start-3">
                <i class="fa-solid fa-user fa-beat"></i>
            </span>
            <input type="text" id="username" name="username" 
                   class="form-control rounded-end-3 border-primary shadow-sm" 
                   placeholder="Enter your username" required>
        </div>

        <!-- Password Field -->
        <div class="mb-3 input-group">
            <span class="input-group-text bg-primary text-white border-0 rounded-start-3">
                <i class="fa-solid fa-lock fa-shake"></i>
            </span>
            <input type="password" id="password" name="password" 
                   class="form-control rounded-end-3 border-primary shadow-sm animated-input" 
                   placeholder="••••••••" required>
        </div>

        <button type="submit" class="btn btn-primary w-100 rounded-3 shadow-sm fw-bold">
            <i class="fa-solid fa-arrow-right-to-bracket me-2"></i>Login
        </button>
    </form>

    <!-- Divider -->
    <div class="d-flex align-items-center my-3">
        <hr class="flex-grow-1">
        <span class="px-2 text-muted">or</span>
        <hr class="flex-grow-1">
    </div>

    <!-- Signup Button -->
    <div class="text-center">
    <button id="signupBtn" class="btn btn-outline-primary w-100 rounded-3 fw-semibold">
        <i class="fa-solid fa-user-plus me-2"></i>Sign Up
    </button>
</div>

<script>
document.getElementById("signupBtn").addEventListener("click", function() {
    let btn = this;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Redirecting...';

    // Delay before going to signup.php
    setTimeout(function() {
        window.location.href = "signup.php";
    }, 1500); // 1.5 seconds
});
</script>


</div>

<!-- Extra styling -->
<style>
body {
    background: linear-gradient(135deg, #74ebd5 0%, #9face6 100%);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.card input:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 6px rgba(13, 110, 253, 0.4);
}
.card button:hover {
    transform: scale(1.03);
    transition: 0.2s ease-in-out;
}
</style>

<script>
$(document).ready(function() {
    $("#loginForm").submit(function(e) {
        e.preventDefault();
        $.ajax({
            url: "login_process.php",
            type: "POST",
            data: $(this).serialize(),
            success: function(response) {
                if (response.trim() === "success") {
                    window.location.href = "dashboard.php";
                } else {
                    $("#alertBox").html(
                        '<div class="alert alert-danger"><i class="fa-solid fa-triangle-exclamation me-2"></i>'+response+'</div>'
                    );
                }
            }
        });
    });
});
</script>
</body>
</html>
