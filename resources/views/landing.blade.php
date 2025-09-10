<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>DinginBro!</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    html, body {
      height: 100%;
      font-family: 'Arial', sans-serif;
      background: #f9f9ff;
    }

    .container {
      position: relative;
      width: 100%;
      height: 100vh;
      border: 3px solid #caa6ff;
      border-radius: 8px;
      overflow: hidden;
      background: url('../asset/bglanding.png') no-repeat center center;
      background-size: cover;
      padding: 50px 40px;
      display: flex;
      flex-direction: column;
      justify-content: flex-start;
    }

    .logo {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 40px;
    }

    .logo img {
      height: 40px;
      width: auto;
    }

    .logo span {
      font-size: 26px;
      font-weight: bold;
      color: #1f4d9f;
    }

    h1 {
     color: #1f4d9f;
     font-size: 64px; /* sebelumnya 52px */
     font-weight: 800;
     margin-bottom: 20px;
   }
   
   p {
     font-size: 26px; /* sebelumnya 22px */
     margin-bottom: 25px;
     line-height: 1.6;
     max-width: 700px; /* agar teks lebih lebar juga */
   }
   
   .subtext {
     font-size: 28px; /* sebelumnya 24px */
     font-weight: 600;
   }

    .cta-button {
      position: absolute;
      right: 50px;
      bottom: 50px;
      background: #ffd500;
      color: #000;
      padding: 18px 36px;
      border: none;
      border-radius: 30px;
      font-size: 20px;
      font-weight: 600;
      cursor: pointer;
      box-shadow: 0 4px 10px rgba(0,0,0,0.15);
      transition: background 0.3s ease;
      text-decoration: none;
    }

    .cta-button:hover {
      background: #ffc400;
    }

    @media (max-width: 768px) {
      .container {
        height: auto;
        padding: 30px;
      }

      h1 {
        font-size: 36px;
      }

      p {
        font-size: 18px;
      }

      .subtext {
        font-size: 20px;
      }

      .cta-button {
        position: static;
        margin-top: 30px;
        align-self: flex-start;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="logo">
      <img src="../asset/logo2.png">
    </div>
    <h1>DinginBro!</h1>
    <p>Ac Terawat, Hidup Lebih Nikmat – Bareng DinginBro.</p>
    <div class="line"></div>
    <div class="subtext">Service Ac Gunung Putri</div>
     <a href="{{ auth()->check() ? route('homeusr') : route('login') }}" class="cta-button">
  Cek Selengkapnya
</a>

  </div>
</body>
</html>
