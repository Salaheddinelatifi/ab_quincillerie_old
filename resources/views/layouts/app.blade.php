
<style>
    /* --- Reset base --- */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

body {
    background-color: #f4f6f8;
    color: #333;
    line-height: 1.6;
}

/* --- Topbar / Navbar --- */
.topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 25px;
    background-color: #fff;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    position: sticky;
    top: 0;
    z-index: 100;
}

.topbar .logo {
    display: flex;
    align-items: center;
    gap: 10px;
}

.topbar .logo img {
    border-radius: 8px;
}

.topbar .nav {
    display: flex;
    gap: 20px;
}

.topbar .nav a {
    text-decoration: none;
    color: #333;
    font-weight: 600;
    padding: 5px 8px;
    border-radius: 5px;
    transition: 0.3s;
}

.topbar .nav a:hover {
    background-color: #007bff;
    color: #fff;
}

.topbar > div:last-child {
    font-weight: 600;
    font-size: 14px;
}

/* --- Main content --- */
main {
    padding: 25px;
    min-height: 80vh;
}

/* --- Footer --- */
footer {
    background-color: #fff;
    padding: 20px 25px;
    box-shadow: 0 -3px 10px rgba(0,0,0,0.05);
    font-size: 14px;
    color: #333;
}

footer strong {
    font-size: 16px;
}

footer div {
    margin-bottom: 5px;
}

/* Social icons in footer */
footer div > div:last-child > div {
    width: 36px;
    height: 36px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-weight: 700;
    cursor: pointer;
    transition: 0.3s;
}

footer div > div:last-child > div:hover {
    opacity: 0.8;
}

/* --- Buttons --- */
button, a.button {
    padding: 8px 15px;
    border-radius: 6px;
    border: none;
    background-color: #007bff;
    color: #fff;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}

button:hover, a.button:hover {
    background-color: #0056b3;
}

/* --- Tables --- */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
    background-color: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

table th, table td {
    padding: 12px 15px;
    text-align: left;
}

table th {
    background-color: #007bff;
    color: #fff;
    font-weight: 600;
}

table tr:nth-child(even) {
    background-color: #f9f9f9;
}

/* --- Forms --- */
form {
    margin-top: 20px;
    margin-bottom: 30px;
    background-color: #fff;
    padding: 20px 25px;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

form input {
    width: 100%;
    padding: 10px 12px;
    margin: 10px 0;
    border-radius: 6px;
    border: 1px solid #ccc;
}

form input:focus {
    border-color: #007bff;
    outline: none;
    box-shadow: 0 0 5px rgba(0,123,255,0.3);
}

/* --- Messages --- */
p.success {
    color: green;
    font-weight: bold;
    margin-bottom: 15px;
}

p.error {
    color: red;
    font-weight: bold;
    margin-bottom: 15px;
}

/* --- Responsive --- */
@media (max-width: 768px) {
    .topbar {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }

    .topbar .nav {
        flex-wrap: wrap;
        gap: 10px;
    }

    table, form {
        font-size: 14px;
    }
}

}

</style>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AB Quincaillerie</title>
    {{-- <link rel="stylesheet" href="{{ asset('css/style.css') }}"> --}}
</head>
<body>


    <!-- Topbar / Navbar -->
    <div class="topbar">
        <div class="logo">
            <div><img src="{{ asset('img/logo.png') }}" alt="logo" width="50" height="50"></div>
            <div>
                <div style="font-size:15px;">AB Quincaillerie</div>
                <div style="font-size:12px;opacity:0.9">Vis & fixations • Outillage • Quincaillerie</div>
            </div>
        </div>
        <nav class="nav">
            <a href="{{ url('/') }}">Home</a>
            <a href="{{ url('/products') }}">Produits</a>
            <a href="{{ url('/contact') }}">Contact</a>
            <a href="{{ url('/localisation') }}">Localisation</a>
            <a href="{{ url('/admin') }}" style="color:#836f00;">Admin</a>
        </nav>
        <div style="margin-left:auto;font-weight:600">
            Tél : 05 22 62 22 06 / 06 41 61 84 64 • cap4vis@gmail.com
        </div>
    </div>

    <!-- Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer>
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px">
            <div>
                <strong>AB Quincaillerie</strong>
                <div style="color:#666">Tél : 05 22 62 22 06 / 06 41 61 84 64 • Mail : cap4vis@gmail.com</div>
                <div style="color:#666;font-size:13px;margin-top:6px">Adresse : 59, Rue Bazas Résidence Listikrar La Gironde - Casablanca </div>
                <div style="color:#666;font-size:13px;margin-top:6px">• Horaires : lundi 8:00 - 17:00</div>
            </div>
            <div style="text-align:right">
                <div style="font-size:13px;color:#777">Suivez-nous</div>
                <div style="margin-top:6px;display:flex;gap:8px;justify-content:flex-end">
                    <div style="width:36px;height:36px;border-radius:8px;background:var(--brand-green);display:flex;align-items:center;justify-content:center;color:rgb(255, 255, 255);font-weight:700">f</div>
                    <div style="width:36px;height:36px;border-radius:8px;background:var(--brand-orange);display:flex;align-items:center;justify-content:center;color:rgba(52, 1, 238, 0.507);font-weight:700">in</div>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
