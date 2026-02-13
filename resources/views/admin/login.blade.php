@extends('layouts.app')

@section('content')
<style>
/* ===== Reset & Fonts ===== */
* { box-sizing: border-box; margin: 0; padding: 0; }
body {
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #2f7b45, #e85a2f);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    overflow: hidden;
}

/* ===== Animation Background ===== */
body::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(45deg, rgba(255,255,255,0.05), rgba(0,0,0,0.05));
    animation: rotate 20s linear infinite;
    z-index: 0;
}
@keyframes rotate {
    0% { transform: rotate(0deg);}
    100% { transform: rotate(360deg);}
}

/* ===== Login Container ===== */
.login-container {
    position: relative;
    background: #fff;
    padding: 50px 40px;
    border-radius: 16px;
    box-shadow: 0 16px 50px rgba(0,0,0,0.3);
    width: 100%;
    max-width: 420px;
    text-align: center;
    z-index: 1;
    animation: fadeIn 1s ease;
}

/* ===== Fade In ===== */
@keyframes fadeIn {
    0% { opacity: 0; transform: translateY(-20px);}
    100% { opacity: 1; transform: translateY(0);}
}

/* ===== Logo ===== */
.login-logo img {
    width: 80px;
    height: 80px;
    margin-bottom: 25px;
    border-radius: 12px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.2);
    transition: transform 0.3s;
}
.login-logo img:hover {
    transform: scale(1.05);
}

/* ===== Heading ===== */
.login-container h2 {
    color: #2f7b45;
    margin-bottom: 30px;
    font-weight: 700;
    font-size: 28px;
}

/* ===== Error Message ===== */
.login-container p.error {
    color: red;
    font-weight: 600;
    margin-bottom: 20px;
}

/* ===== Form Fields ===== */
.login-container form div {
    margin-bottom: 18px;
    position: relative;
}

.login-container label {
    display: block;
    font-weight: 600;
    margin-bottom: 6px;
    font-size: 14px;
    color: #333;
}

.login-container input {
    width: 100%;
    padding: 12px 14px 12px 40px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 15px;
    transition: all 0.3s;
}

.login-container input:focus {
    border-color: #2f7b45;
    box-shadow: 0 0 8px rgba(47,123,69,0.3);
    outline: none;
}

/* ===== Input Icons ===== */
.login-container div i {
    position: absolute;
    left: 10px;
    top: 36px;
    color: #999;
}

/* ===== Button ===== */
.login-container button {
    width: 100%;
    padding: 14px;
    background: linear-gradient(90deg, #2f7b45, #e85a2f);
    color: #fff;
    border: none;
    border-radius: 10px;
    font-weight: 700;
    font-size: 16px;
    cursor: pointer;
    overflow: hidden;
    position: relative;
    transition: all 0.3s;
}

.login-container button:hover {
    background: linear-gradient(90deg, #256f3a, #d24e28);
    transform: translateY(-2px);
}

/* ===== Ripple Effect ===== */
.login-container button:after {
    content: '';
    position: absolute;
    width: 100px;
    height: 100px;
    background: rgba(255,255,255,0.3);
    display: block;
    border-radius: 50%;
    opacity: 0;
    pointer-events: none;
    transform: scale(1);
    animation: ripple 0.6s linear;
}
.login-container button:active:after {
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%) scale(0);
    opacity: 1;
}
@keyframes ripple {
    to { transform: translate(-50%, -50%) scale(4); opacity: 0;}
}

/* ===== Responsive ===== */
@media (max-width: 480px) {
    .login-container { padding: 35px 20px; }
    .login-logo img { width: 60px; height: 60px; }
    .login-container h2 { font-size: 22px; }
}
</style>

<div class="login-container">
    <div class="login-logo">
        <img src="{{ asset('img/logo.png') }}" alt="Logo">
    </div>

    <h2>Admin Login</h2>

    @if(session('error'))
        <p class="error">{{ session('error') }}</p>
    @endif

    <form method="POST" action="{{ url('admin/login') }}">
        @csrf
        <div>
            <i class="fa fa-user"></i>
            <label>Username</label>
            <input type="text" name="username" placeholder="Entrez votre username" required>
        </div>
        <div>
            <i class="fa fa-lock"></i>
            <label>Password</label>
            <input type="password" name="password" placeholder="Entrez votre mot de passe" required>
        </div>
        <button type="submit">Login</button>
    </form>
</div>

<!-- FontAwesome pour les icônes -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endsection