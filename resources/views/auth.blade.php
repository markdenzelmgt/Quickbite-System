<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>QuickBite Auth</title>
<link rel="stylesheet" href="{{ asset('css/auth.css') }}">
<script src="https://kit.fontawesome.com/4d37930b61.js" crossorigin="anonymous"></script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Kumbh+Sans:wght,YOPQ@100..900,300&display=swap" rel="stylesheet">
<style>

    body {
        margin: 0;
        padding: 0;
        font-family: 'Kumbh Sans', sans-serif;
        background-color: #f4f4f4;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    /* Title */
    .auth-title {
        font-size: 28px;
        font-weight: 700;
        text-align: center;
        margin-bottom: 20px;
        color: #2c2c2c;
    }

    .auth__container {
        background-color: #2c2c2c; /* dark grey */
        padding: 40px;
        border-radius: 15px; /* rounded corners */
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        width: 350px;
        color: white;
        text-align: center;
    }

    .auth__container h2 {
        margin-bottom: 20px;
    }

    .auth__container input {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border: none;
        border-radius: 8px;
    }

    .auth__container button {
        width: 100%;
        padding: 10px;
        border: none;
        border-radius: 8px;
        background-color: #d41111;
        color: white;
        font-size: 16px;
        cursor: pointer;
        transition: background 0.3s;
    }

    .auth__container button:hover {
        background-color: #a00c0c;
    }

    /* Toggle buttons */
    .toggle-buttons {
        display: flex;
        justify-content: space-between;
        margin-bottom: 20px;
    }

    .toggle-buttons button {
        width: 48%;
        padding: 10px;
        border: none;
        border-radius: 8px;
        background-color: #444;
        color: white;
        font-weight: bold;
        cursor: pointer;
        transition: background 0.3s;
    }

    .toggle-buttons button.active,
    .toggle-buttons button:hover {
        background-color: #d41111; /* red on hover or active */
    }

    .login-form {
        display: none;
    }

</style>
</head>
<body>

<!-- Centered Title -->
<div class="auth-title">
    <a href="/" id="navbar__logo">
        <i class="fa-solid fa-burger" style="color: #961212; font-size: 30px;"></i> QUICKBITE
    </a>
</div>

<div class="auth__container">

    <!-- Toggle Buttons -->
    <div class="toggle-buttons">
        <button id="signupToggle" class="active">Sign Up</button>
        <button id="loginToggle">Login</button>
    </div>

    <!-- Sign Up Form -->
    <form method="POST" action="{{ route('register') }}" class="signup-form">
        @csrf
        <h2>Sign Up</h2>
        <input type="text" name="name" placeholder="Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="password_confirmation" placeholder="Confirm Password" required>
        <button type="submit">Sign Up</button>
    </form>

    <!-- Login Form -->
    <form method="POST" action="{{ route('login') }}" class="login-form">
        @csrf
        <h2>Login</h2>
        <input type="text" name="name" placeholder="Name" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

</div>
<div class="auth-title">
    <h3>Crave it, Grab it, Go!</h3>
</div>

<script>
    const signupToggle = document.getElementById('signupToggle');
    const loginToggle = document.getElementById('loginToggle');
    const signupForm = document.querySelector('.signup-form');
    const loginForm = document.querySelector('.login-form');

    signupToggle.addEventListener('click', () => {
        signupForm.style.display = 'block';
        loginForm.style.display = 'none';
        signupToggle.classList.add('active');
        loginToggle.classList.remove('active');
    });

    loginToggle.addEventListener('click', () => {
        signupForm.style.display = 'none';
        loginForm.style.display = 'block';
        loginToggle.classList.add('active');
        signupToggle.classList.remove('active');
    });
</script>

</body>
</html>
