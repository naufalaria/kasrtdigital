<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>Foto Bukti - KasRT Digital</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; background: #0f172a; color: #f8fafc; font-family: Arial, sans-serif; }
        header { padding: 16px 20px; border-bottom: 1px solid #334155; font-size: 14px; font-weight: 600; }
        main { min-height: calc(100vh - 53px); display: grid; place-items: center; padding: 20px; }
        img { display: block; max-width: 100%; max-height: calc(100vh - 93px); object-fit: contain; }
    </style>
</head>
<body>
    <header>Foto Bukti · KasRT Digital</header>
    <main>
        <img src="{{ $imageUrl }}" alt="Foto bukti transaksi">
    </main>
</body>
</html>
