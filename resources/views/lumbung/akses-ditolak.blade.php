<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Akses lumbung · e-Leuit</title>
    <link rel="stylesheet" href="{{ asset('css/workspace.css') }}">
</head>
<body class="p-6">
    <main class="max-w-lg p-6 bg-surface border rounded-md flex flex-col gap-4">
        <h1 class="text-headline-sm">Akses lumbung</h1>
        <p>{{ $message }}</p>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="bg-primary text-on-primary px-4 py-2 rounded-DEFAULT">Keluar</button>
        </form>
    </main>
</body>
</html>
