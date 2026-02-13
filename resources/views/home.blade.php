@extends('layouts.app')

@section('content')
<section class="hero">
    <div class="hero-left">
        <div class="eyebrow">Quincaillerie & fixation</div>
        <h1>Vis, boulons, écrous — tout pour fixer et réparer</h1>
        <p class="lead">Nous proposons une large sélection de visserie, boulonnerie, rivets et outillage pour professionnels et bricoleurs. Qualité industrielle, conseil pratique et service de coupe/tri sur demande.</p>
        <a class="cta" href="{{ url('/products') }}">Voir la collection</a>
    </div>
    <aside class="hero-right">
        <img src="{{ asset('img/logo-bg.png') }}" alt="AB Quincaillerie" />
        <div style="margin-top:12px;font-size:13px;color:#555">Vis, boulons, écrous - tout pour fixer et réparer — Chez youssef</div>
    </aside>
</section>
@endsection


<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>AB Quincaillerie — Quincaillerie & Fixation</title>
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

    /* Reset / basic */
    *{box-sizing:border-box}
    html,body{height:100%}
    body{
      margin:0;
      font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      -webkit-font-smoothing:antialiased;
      background: linear-gradient(180deg,var(--muted),#ffffff 40%);
      color:var(--brand-dark);
      -webkit-font-smoothing:antialiased;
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

    /* Hero */
    .hero{
      display:grid;grid-template-columns:1fr 420px;gap:28px;align-items:center;padding:44px 56px;
    }
    .hero-left{max-width:760px}
    .eyebrow{color:var(--brand-green);font-weight:700;letter-spacing:1px;text-transform:uppercase;font-size:14px}
    h1{font-size:48px;margin:10px 0 10px;line-height:1.2}
    p.lead{color:#444;margin:0 0 18px;line-height:1.5;font-size:18px}

    .cta{
      display:inline-block;background:var(--brand-green);color:white;padding:12px 18px;border-radius:10px;text-decoration:none;font-weight:600;box-shadow:var(--card-shadow);transition:background 0.3s;
    }
    .cta:hover{
      background:#256f3a;
    }

    .hero-right{
      background:var(--glass);padding:18px;border-radius:12px;box-shadow:var(--card-shadow);display:flex;flex-direction:column;align-items:center;justify-content:center;
    }
    .hero-right img{max-width:100%;border-radius:6px;border:6px solid rgba(255,255,255,0.6)}

    /* Products grid */
    .products{padding:18px 56px 80px;display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
    .card{background:white;border-radius:12px;padding:18px;box-shadow:var(--card-shadow);display:flex;gap:12px;align-items:center;transition:transform 0.3s, box-shadow 0.3s;}
    .card:hover{
      transform:translateY(-5px);
      box-shadow:0 12px 30px rgba(43,43,43,0.2);
    }
    .card img{width:96px;height:96px;object-fit:contain;background:linear-gradient(180deg,#fff,#fafafa);padding:8px;border-radius:8px;border:1px solid var(--accent)}
    .card h3{margin:0;font-size:16px;color:var(--brand-dark)}
    .card p{margin:6px 0 0;color:#666;font-size:13px}

    /* Contact section (added for customer interaction) */
    .contact{
      padding:40px 56px;background:linear-gradient(180deg,#fafafa,#fff);border-top:1px solid #eee;
    }
    .contact h2{
      text-align:center;margin-bottom:20px;color:var(--brand-dark);
    }
    .contact-form{
      max-width:600px;margin:0 auto;display:grid;gap:16px;
    }
    .contact-form input,
    .contact-form textarea{
      padding:12px;border:1px solid var(--accent);border-radius:8px;font-size:16px;
    }
    .contact-form button{
      background:var(--brand-orange);color:white;padding:12px;border:none;border-radius:8px;font-weight:600;cursor:pointer;transition:background 0.3s;
    }
    .contact-form button:hover{
      background:#c44a26;
    }

    /* Footer */
    footer{padding:32px 56px;background:linear-gradient(180deg,#fff, #fafafa);border-top:1px solid #eee;margin-top:40px}
    .contacts{display:flex;gap:24px;align-items:center}

    /* Responsive improvements */
    @media (max-width:1024px){
      .hero{grid-template-columns:1fr;padding:28px 40px}
      .products{grid-template-columns:repeat(2,1fr);padding:18px 40px}
    }
    @media (max-width:768px){
      .hero{grid-template-columns:1fr;padding:28px 20px}
      .hero-right img{max-width:100%}
      .products{grid-template-columns:1fr;padding:18px 20px}
      h1{font-size:36px}
      .topbar{padding:10px 20px;flex-wrap:wrap}
      .nav{order:2;width:100%;justify-content:space-around;margin-left:0;margin-top:10px}
      .logo{order:1}
      footer{padding:20px;text-align:center}
      .contacts{flex-direction:column;gap:12px}
      .contact{padding:20px}
    }
    @media (max-width:480px){
      h1{font-size:28px}
      .topbar{padding:10px}
      .products{grid-template-columns:1fr;padding:14px}
      .contact-form{max-width:100%}
    }

  </style>
</head>
{{-- <body>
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

  <section class="hero">
    <div class="hero-left">
      <div class="eyebrow">Quincaillerie & fixation</div>
      <h1>Vis, boulons, écrous — tout pour fixer et réparer</h1>
      <p class="lead">Nous proposons une large sélection de visserie, boulonnerie, rivets et outillage pour professionnels et bricoleurs. Qualité industrielle, conseil pratique et service de coupe/tri sur demande.</p>
      <a class="cta" href="products.html">Voir la collection</a>
    </div>
    <aside class="hero-right">
      <img src="/img/logo-bg.png" alt="AB Quincaillerie" />
      <div style="margin-top:12px;font-size:13px;color:#555">Vis, boulons, écrous - tout pour fixer et réparer — Chez youssef</div>
    </aside>
  </section>

  <section id="products" class="products">
    <article class="card">
      <img src="/img/a.webp" alt="vis bois"/>
      <div>
        <h3>Vis Bois</h3>
        <p>Taille : 30–120 mm<br>Prix : 0.20–1.00 MAD / Gros</p>
      </div>
    </article>

    <article class="card">
      <img src="/img/spax.webp" alt="boulons"/>
      <div>
        <h3>Boulons Hexagonaux</h3>
        <p>Taille : M6–M16<br>Prix : 0.50–3.50 MAD / Gros</p>
      </div>
    </article>

    <article class="card">
      <img src="/img/article.webp" alt="rivets"/>
      <div>
        <h3>Rivets Pop</h3>
        <p>Taille : 2–6 mm<br>Prix : 0.30–1.20 MAD / Gros</p>
      </div>
    </article>

    <article class="card">
      <img src="/img/foret.webp" alt="forets"/>
      <div>
        <h3>Forets Métal</h3>
        <p>Taille : 3–12 mm<br>Prix : 5–25 MAD / Gros</p>
      </div>
    </article>

    <article class="card">
      <img src="/img/cro.webp" alt="écrous"/>
      <div>
        <h3>Écrous Zinc</h3>
        <p>Taille : M4–M16<br>Prix : 0.10–0.80 MAD / Gros</p>
      </div>
    </article>
    <article class="card">
      <img src="/img/spax.webp" alt="boulons"/>
      <div>
        <h3>Boulons Hexagonaux</h3>
        <p>Taille : M6–M16<br>Prix : 0.50–3.50 MAD / Gros</p>
      </div>
    </article>

    <article class="card">
      <img src="/img/cheville.webp" alt="chevilles"/>
      <div>
        <h3>Chevilles</h3>
        <p>Taille : 4–10 mm<br>Prix : 0.15–0.70 MAD / Gros</p>
      </div>
    </article>
    <article class="card">
      <img src="/img/spax.webp" alt="boulons"/>
      <div>
        <h3>Boulons Hexagonaux</h3>
        <p>Taille : M6–M16<br>Prix : 0.50–3.50 MAD / Gros</p>
      </div>
    </article>
  </section>

  <section id="contact" class="contact">
    <h2>Contactez-nous</h2>
    <form class="contact-form" action="#" method="post">
      <input type="text" name="name" placeholder="Votre nom" required>
      <input type="email" name="email" placeholder="Votre email" required>
      <textarea name="message" rows="5" placeholder="Votre message" required></textarea>
      <button type="submit" >Envoyer</button>
    </form>
  </section>

  <footer>
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px">
      <div>
        <strong>AB Quincaillerie</strong>
        <div style="color:#666">Tél : 05 22 62 22 06 / 06 41 61 84 64 • Mail : cap4vis@gmail.com</div>
        <div style="color:#666;font-size:13px;margin-top:6px">Adresse : 59, Rue Bazas Résidence Listikrar La Gironde - Casablanca </div>
        
        <div style="color:#666;font-size:13px;margin-top:6px">• Horaires : lundi9-8:00 - 17:00</div>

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

</body> --}}
</html>
