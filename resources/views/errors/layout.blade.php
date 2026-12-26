<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $code }} · Poliklinik UDINUS</title>
    <style>
        :root { color-scheme: light; font-family: Arial, Helvetica, sans-serif; color: #152943; background: #f3f7fb; }
        * { box-sizing: border-box; }
        body { min-height: 100vh; margin: 0; display: grid; place-items: center; padding: 24px; }
        main { width: min(100%, 540px); padding: clamp(28px, 7vw, 52px); border: 1px solid #dce6f1; border-radius: 22px; background: #fff; box-shadow: 0 18px 55px rgb(8 43 99 / 9%); text-align: center; }
        .brand { margin: 0 0 30px; color: #0b3d7d; font-size: 14px; font-weight: 700; letter-spacing: .04em; }
        .code { margin: 0; color: #1269b3; font-size: clamp(52px, 13vw, 76px); font-weight: 800; letter-spacing: -.06em; line-height: 1; }
        h1 { margin: 18px 0 10px; font-size: clamp(22px, 5vw, 28px); }
        .message { margin: 0; color: #52647b; font-size: 15px; line-height: 1.7; }
        a { display: inline-flex; min-height: 44px; align-items: center; justify-content: center; margin-top: 28px; padding: 0 20px; border-radius: 11px; background: #1269b3; color: #fff; font-size: 14px; font-weight: 700; text-decoration: none; }
        a:hover { background: #0b5598; }
        a:focus-visible { outline: 3px solid #78b9ed; outline-offset: 3px; }
    </style>
</head>
<body>
    <main>
        <p class="brand">Poliklinik UDINUS · Klinik Pratama</p>
        <p class="code" aria-hidden="true">{{ $code }}</p>
        <h1>{{ $heading }}</h1>
        <p class="message">{{ $message }}</p>
        <a href="{{ route('login') }}">Kembali ke halaman masuk</a>
    </main>
</body>
</html>
