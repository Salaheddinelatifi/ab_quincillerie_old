@extends('layouts.app')

@section('content')
<section class="localisation" style="padding:40px 56px;">
    <h2>Notre Localisation</h2>
    <p>Vous pouvez nous trouver ici :</p>

    <div style="max-width:800px; margin:0 auto;">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3328.123456789!2d-7.617!3d33.587!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xdaf7f123456789%3A0xabcdef123456789!2s59%20Rue%20Bazas%2C%20Casablanca!5e0!3m2!1sfr!2sma!4v1234567890" 
            width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy">
        </iframe>
    </div>
</section>
@endsection


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Localisation</title>
    
    <style>
    :root{
      --brand-orange: #e85a2f; /* sampled warm orange from photo */
      --brand-green: #2f7b45;  /* sampled green used in "QUINCAILLERIE" */
      --brand-dark: #2b2b2b;
      --muted: #f3f3f3;
      --accent: #bdbdbd;
      --glass: rgba(255,255,255,0.85);
      --card-shadow: 0 8px 20px rgba(43,43,43,0.12);
    }

    /* Top bar */
    .topbar{
      background: linear-gradient(90deg,var(--brand-orange), #d24e28);
      color:white;
      padding:14px 22px;
      display:flex;
      align-items:center;
      gap:16px;
      border-bottom:6px solid rgba(0,0,0,0.04);
    }
    .logo{
      display:flex;align-items:center;gap:12px;font-weight:700;font-size:18px;
    }
    .logo .dot{width:44px;height:44px;border-radius:8px;background:linear-gradient(180deg,var(--brand-green),#2a6f3f);display:flex;align-items:center;justify-content:center;color:white;font-size:18px}

    /* Navigation (added for better UX) */
    .nav{
      display:flex;gap:20px;margin-left:auto;
    }
    .nav a{
      color:white;text-decoration:none;font-weight:600;
    }
    .nav a:hover{
      text-decoration:underline;
    }

        body {
    font-family: Arial, sans-serif;
    text-align: center;
}

.map-container {
    width: 90%;
    max-width: 800px;
    height: 400px;
    margin: auto;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}

.map-container iframe {
    width: 100%;
    height: 100%;
    border: 0;
}

    </style>
    


{{-- </head>
<body>
<div class="topbar">
    <div class="logo">
      <div><img src="img/logo.png" alt="logo" width="50" height="50"></div>
      <div>
        <div style="font-size:15px;">AB Quincaillerie</div>
        <div style="font-size:12px;opacity:0.9">Vis & fixations • Outillage • Quincaillerie</div>
      </div>
    </div>
    <nav class="nav">
    <a href="{{ url('/') }}">home</a>
    <a href="{{ url('/products') }}">Produits</a>
    <a href="{{ url('/contact') }}">Contact</a>
    <a href="{{ url('/localisation') }}">Localisation</a>

    </nav>
    <div style="margin-left:auto;font-weight:600">Tél : 05 22 62 22 06 / 06 41 61 84 64 • cap4vis@gmail.com</div>
  </div>
<div >
      <div><img src="img/logo.png" alt="logo" width="50" height="50"></div>
      <div>
        <div style="font-size:15px;"> <h1>📍AB Quincaillerie</h1> </div>
        <div style="font-size:12px;opacity:0.9">Vis & fixations • Outillage • Quincaillerie</div>
      </div>
    </div>


<div class="map-container">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1661.8833114913198!2d-7.602312761089984!3d33.585408193334096!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xda7cdadbdf879af%3A0x6fa4487cc78fd15d!2sAB%20QUINCAILLERIE!5e0!3m2!1sfr!2sma!4v1767608772773!5m2!1sfr!2sma" 
    width="600" height="450" style="border:0;" 
    allowfullscreen="" 
    loading="lazy" 
    referrerpolicy="no-referrer-when-downgrade">
</iframe>
    
</div>

</body> --}}
</html>
