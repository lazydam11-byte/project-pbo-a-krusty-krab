<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Krusty Krab — Selamat Datang</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
            background-color: #e8f6fc;
            color: #102a43;
        }

        .topbar {
            background-color: #0e7490;
            color: #ffffff;
            padding: 14px 24px;
            border-bottom: 4px solid #facc15;
        }

        .topbar-inner {
            max-width: 900px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 0.6px;
        }

        .badge-top {
            background-color: #facc15;
            color: #102a43;
            font-size: 12px;
            font-weight: bold;
            padding: 5px 11px;
            border-radius: 999px;
        }

        .container {
            max-width: 900px;
            margin: 36px auto;
            padding: 0 20px;
        }

        .hero {
            background-color: #ffffff;
            border: 2px solid #0284c7;
            border-radius: 12px;
            padding: 34px 28px;
            text-align: center;
            box-shadow: 0 8px 20px rgba(2, 132, 199, 0.14);
        }

        .kicker {
            display: inline-block;
            background-color: #e0f2fe;
            color: #0369a1;
            border: 1px solid #7dd3fc;
            font-size: 12px;
            font-weight: bold;
            padding: 5px 12px;
            border-radius: 999px;
            margin-bottom: 12px;
        }

        .hero h1 {
            margin: 0 0 12px;
            font-size: 32px;
            color: #0369a1;
        }

        .hero p {
            margin: 0 auto 22px;
            max-width: 620px;
            line-height: 1.65;
            color: #334e68;
        }

        .accent-strip {
            display: inline-block;
            background-color: #fef08a;
            color: #102a43;
            border: 1px solid #eab308;
            padding: 7px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
        }

        .section-title {
            margin: 34px 0 16px;
            font-size: 21px;
            color: #0c4a6e;
            border-left: 5px solid #0284c7;
            padding-left: 12px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 18px;
        }

        .card {
            background-color: #ffffff;
            border: 2px solid #bae6fd;
            border-radius: 10px;
            padding: 20px;
        }

        .card h3 {
            margin: 0 0 8px;
            font-size: 18px;
            color: #0284c7;
        }

        .card p {
            margin: 0 0 14px;
            font-size: 14px;
            line-height: 1.55;
            color: #486581;
        }

        .price {
            display: inline-block;
            background-color: #fef9c3;
            color: #854d0e;
            font-weight: bold;
            font-size: 15px;
            padding: 4px 10px;
            border-radius: 6px;
        }

        .creators-box {
            background-color: #ffffff;
            border: 2px solid #0284c7;
            border-radius: 10px;
            padding: 22px 24px;
        }

        .creator-list {
            margin: 0;
            padding-left: 20px;
            line-height: 1.9;
            color: #102a43;
            font-size: 15px;
        }

        .creator-list li strong {
            color: #0369a1;
        }

        .footer {
            margin-top: 40px;
            padding: 20px;
            text-align: center;
            font-size: 13px;
            color: #486581;
        }
    </style>
</head>

<body>
    <header class="topbar">
        <div class="topbar-inner">
            <div class="brand">KRUSTY KRAB</div>
            <div class="badge-top">RAINBOW &amp; SEA BREEZE</div>
        </div>
    </header>

    <main class="container">
        <section class="hero">
            <div class="kicker">BIKINI BOTTOM KITCHEN</div>
            <h1>Selamat Datang di Krusty Krab</h1>
            <p>
                Selamat datang! Nikmati burger panggang hangat dengan cita rasa khas, camilan renyah,
                dan minuman segar dalam suasana cerah penuh semangat.
            </p>
            <div class="accent-strip">Siap Melayani Pesanan Anda Hari Ini</div>
        </section>

        <h2 class="section-title">Menu Favorit</h2>
        <div class="grid">
            <div class="card">
                <h3>Krabby Patty</h3>
                <p>Roti bun lembut dengan patty gurih, selada, tomat, acar, bawang bombay, dan saus khas.</p>
                <span class="price">Rp 25.000</span>
            </div>

            <div class="card">
                <h3>Kelp Fries</h3>
                <p>Kentang goreng renyah dengan taburan bumbu rumput laut yang gurih.</p>
                <span class="price">Rp 15.000</span>
            </div>

            <div class="card">
                <h3>Kelp Shake</h3>
                <p>Minuman shake dingin yang menyegarkan sebagai teman santap burger.</p>
                <span class="price">Rp 18.000</span>
            </div>
        </div>

        <h2 class="section-title">Dibuat Oleh</h2>
        <div class="creators-box">
            <ul class="creator-list">
                <li><strong>Khairul Adam Efendi</strong> - 4525210035</li>
                <li><strong>Kevin Samuel F.</strong> - 4525210033</li>
            </ul>
        </div>
    </main>

    <footer class="footer">
        Krusty Krab &copy; {{ date('Y') }} &mdash; Laravel Backend &amp; API Showcase
    </footer>
</body>

</html>