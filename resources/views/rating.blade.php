<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pembayaran Berhasil & Rating</title>
  <!-- CDN Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: url("{{ asset('asset/bglog.png') }}") no-repeat center center fixed;
      background-size: cover;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
    }

    /* Logo pojok kiri atas */
    .logo {
      position: fixed;
      top: 15px;
      left: 20px;
      z-index: 1000;
    }

    .logo img {
      width: 130px;
      height: auto;
    }

    .card {
      background: rgba(255,255,255,0.9);
      border-radius: 15px;
      padding: 30px;
      text-align: center;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
      width: 350px;
  
    }

    .success-icon {
      font-size: 60px;
      color: #28a745;
      margin-bottom: 15px;
    }

    h2 {
      color: #333;
      margin: 10px 0 20px;
    }

    h3 {
      margin-top: 15px;
      margin-bottom: 10px;
      color: #444;
    }

    .stars {
      margin: 15px 0;
    }

    .stars i {
      font-size: 30px;
      color: #ccc;
      cursor: pointer;
      transition: color 0.2s;
    }

    .stars i.active {
      color: #ffc107;
    }

    textarea {
      width: 100%;
      min-height: 80px;
      border-radius: 10px;
      border: 1px solid #ccc;
      padding: 10px;
      font-size: 14px;
      resize: none;
    }

    button {
      margin-top: 15px;
      background: #007bff;
      color: #fff;
      border: none;
      padding: 10px 15px;
      border-radius: 8px;
      cursor: pointer;
      font-size: 16px;
    }

    button:hover {
      background: #0056b3;
    }
  </style>
</head>
<body>

  <!-- Logo pojok kiri atas -->
  <div class="logo">
    <img src="{{ asset('asset/logo2.png') }}" alt="DinginBro! Logo">
  </div>

  <div class="card">
    <div class="success">
      <h2>Write Review DinginBro!</h2>
    </div>

    <form action="{{ route('rating.store', $pesanan->id) }}" method="POST">
    @csrf
    <h3>Tulis Review</h3>
    <div class="stars" id="starContainer">
        <i class="fa-solid fa-star" data-value="1"></i>
        <i class="fa-solid fa-star" data-value="2"></i>
        <i class="fa-solid fa-star" data-value="3"></i>
        <i class="fa-solid fa-star" data-value="4"></i>
        <i class="fa-solid fa-star" data-value="5"></i>
    </div>
    <input type="hidden" name="rating" id="ratingValue">
    <input type="hidden" name="nama_pemesan" value="{{ $pesanan->nama }}">
    <textarea name="review" placeholder="Tulis review Anda..."></textarea>
    <br>
    <button type="submit">Kirim Ulasan</button>
</form>

  </div>

  <script>
    const stars = document.querySelectorAll('.stars i');
    const ratingValue = document.getElementById('ratingValue');

    stars.forEach(star => {
      star.addEventListener('click', () => {
        let value = star.getAttribute('data-value');
        ratingValue.value = value;

        stars.forEach(s => s.classList.remove('active'));
        for (let i = 0; i < value; i++) {
          stars[i].classList.add('active');
        }
      });
    });
  </script>
</body>
</html>
