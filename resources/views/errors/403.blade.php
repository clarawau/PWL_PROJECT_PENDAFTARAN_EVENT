<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 - Akses Ditolak</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased flex items-center justify-center px-4">
    <div class="max-w-md text-center">
        <p class="text-7xl font-bold text-indigo-600">403</p>
        <h1 class="mt-4 text-2xl font-bold">Akses ditolak</h1>
        <p class="mt-2 text-slate-500">Kamu tidak punya izin untuk membuka halaman ini.</p>
        <a href="{{ route('home') }}" class="mt-8 inline-block rounded-lg bg-indigo-600 px-6 py-3 font-semibold text-white hover:bg-indigo-700">
            Kembali ke Beranda
        </a>
    </div>
</body>
</html>