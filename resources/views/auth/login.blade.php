<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>DinginBro! - Sign In</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Arial', sans-serif;
    }
    body, html { height: 100%; }
    body {
      background: #eaeef3 url('{{ asset("asset/bglog.png") }}') no-repeat top center;
      background-size: cover;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .container {
      display: flex;
      width: 900px;
      height: 500px;
      background: transparent;
      border: 2px solid rgba(0, 0, 0, 0.2);
      backdrop-filter: blur(20px);
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
      color: #fff;
      border-radius: 45px;
      overflow: hidden;
      position: relative;
      z-index: 1;
    }
    .left {
      flex: 1;
      padding: 60px 40px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    .left h1 {
      font-size: 48px;
      color: #164278;
      font-weight: bold;
      margin-bottom: 20px;
    }
    .left p {
      font-size: 16px;
      color: #333;
      line-height: 1.6;
    }
    .left hr {
      width: 40px;
      margin: 24px 0 16px;
      border: 1.5px solid #164278;
    }
    .right {
      flex: 1;
      background: rgba(255, 255, 255, 0.3);
      backdrop-filter: blur(20px);
      padding: 60px 40px;
      border-top-left-radius: 50px;
      border-bottom-left-radius: 50px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    .right h2 {
      font-size: 28px;
      color: #164278;
      margin-bottom: 40px;
      text-align: center;
      font-weight: bold;
    }
    .input-field { margin-bottom: 20px; }
    .input-field input {
      width: 100%;
      padding: 14px 20px;
      border-radius: 24px;
      border: 1.5px solid #164278;
      background: transparent;
      outline: none;
      font-size: 16px;
      color: #333;
    }
    .input-field input::placeholder { color: #888; }
    .signup {
      text-align: center;
      font-size: 14px;
      margin-bottom: 20px;
      color: #777;
    }
    .signup a {
      color: #164278;
      text-decoration: none;
      font-weight: bold;
    }
    .submit-btn {
      width: 100%;
      padding: 14px;
      border: none;
      border-radius: 24px;
      font-size: 16px;
      color: white;
      background: linear-gradient(to right, #b8d8d8, #a5b8d8, #8d8dd8);
      cursor: pointer;
      transition: background 0.3s ease;
    }
    .submit-btn:hover { opacity: 0.9; }
    @media (max-width: 768px) {
      .container {
        flex-direction: column;
        width: 90%;
        height: auto;
      }
      .right {
        border-radius: 0;
        padding: 40px 20px;
      }
      .left {
        text-align: center;
        padding: 40px 20px;
      }
      .left hr { margin: 16px auto; }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="left">
      <h1>Welcome!</h1>
      <hr />
      <p>Ac Terawat, Hidup Lebih<br>Nikmat – Bareng DinginBro.</p>
    </div>
    <div class="right">
      <h2>Sign in</h2>
      <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="input-field">
          <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required autofocus />
          @error('email') <small style="color:red;">{{ $message }}</small> @enderror
        </div>
        <div class="input-field">
          <input type="password" name="password" placeholder="Password" required />
          @error('password') <small style="color:red;">{{ $message }}</small> @enderror
        </div>
        <div class="signup">
          Belum punya akun? 
          <a href="{{ route('register') }}" class="cta-button">Daftar Disini</a>
        </div>
        <button type="submit" class="submit-btn">Login</button>
      </form>
    </div>
  </div>
</body>
</html>
