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
    <title>Sign Up</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">

<div class="card shadow-lg border-0 p-4 rounded-4" style="width: 400px; background: #ffffff;">
    <h3 class="text-center mb-4 fw-bold text-success"><i class="fa-solid fa-user-plus fa-bounce me-2"></i>Create Account</h3>
    <p class="text-center text-muted mb-4">Fill in the details to sign up</p>

    <div id="alertBox"></div>
    <form id="signupForm">
        <!-- Username -->
        <div class="mb-3 input-group">
            <span class="input-group-text bg-success text-white border-0 rounded-start-3">
                <i class="fa-solid fa-user"></i>
            </span>
            <input type="text" id="username" name="username" class="form-control rounded-end-3 border-success shadow-sm" placeholder="Username" required>
        </div>

        <!-- Full Name -->
        <div class="mb-3 input-group">
            <span class="input-group-text bg-success text-white border-0 rounded-start-3">
                <i class="fa-solid fa-id-card"></i>
            </span>
            <input type="text" id="fullname" name="fullname" class="form-control rounded-end-3 border-success shadow-sm" placeholder="Full Name" required>
        </div>

        <!-- Password -->
        <div class="mb-3 input-group">
            <span class="input-group-text bg-success text-white border-0 rounded-start-3">
                <i class="fa-solid fa-lock"></i>
            </span>
            <input type="password" id="password" name="password" class="form-control rounded-end-3 border-success shadow-sm" placeholder="Password" required>
        </div>

        <!-- Confirm Password -->
        <div class="mb-3 input-group">
            <span class="input-group-text bg-success text-white border-0 rounded-start-3">
                <i class="fa-solid fa-key"></i>
            </span>
            <input type="password" id="confirm_password" name="confirm_password" class="form-control rounded-end-3 border-success shadow-sm" placeholder="Confirm Password" required>
        </div>

        <button type="submit" class="btn btn-success w-100 rounded-3 shadow-sm fw-bold">
            <i class="fa-solid fa-user-plus me-2"></i>Sign Up
        </button>
    </form>

    <!-- Divider -->
    <div class="d-flex align-items-center my-3">
        <hr class="flex-grow-1">
        <span class="px-2 text-muted">or</span>
        <hr class="flex-grow-1">
    </div>

    <!-- Back to Login -->
    <div class="text-center">
        <a href="index.php" class="btn btn-outline-success w-100 rounded-3 fw-semibold">
            <i class="fa-solid fa-right-to-bracket me-2"></i>Back to Login
        </a>
    </div>
</div>

<!-- Page Styling -->
<style>
body {
    background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}
.card input:focus {
    border-color: #198754;
    box-shadow: 0 0 6px rgba(25, 135, 84, 0.5);
}
.card button:hover {
    transform: scale(1.03);
    transition: 0.2s ease-in-out;
}
</style>

<script>
$(document).ready(function() {
    $("#signupForm").submit(function(e) {
        e.preventDefault();

        // Check if passwords match before sending
        let pass = $("#password").val();
        let confirm = $("#confirm_password").val();
        if (pass !== confirm) {
            $("#alertBox").html('<div class="alert alert-danger"><i class="fa-solid fa-triangle-exclamation me-2"></i>Passwords do not match</div>');
            return;
        }

        $.ajax({
            url: "signup_process.php",
            type: "POST",
            data: $(this).serialize(),
            success: function(response) {
                if (response.trim() === "success") {
                    $("#alertBox").html('<div class="alert alert-success"><i class="fa-solid fa-circle-check me-2"></i>Account created! Redirecting...</div>');
                    setTimeout(() => {
                        window.location.href = "index.php";
                    }, 2000);
                } else {
                    $("#alertBox").html('<div class="alert alert-danger"><i class="fa-solid fa-triangle-exclamation me-2"></i>'+response+'</div>');
                }
            }
        });
    });
});
</script>
</body>
</html>



