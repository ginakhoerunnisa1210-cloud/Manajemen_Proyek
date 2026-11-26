<!DOCTYPE html>
<html lang="id" class="light">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>@yield('title', 'Login') | TukangAja</title>
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
@include('layouts.partials.tailwind-config')
<style>
  body { font-family: 'Hanken Grotesk', sans-serif; }
  .login-card { background: #ffffff; border: 1px solid #e5e7eb; }
  input[type="password"]::-ms-reveal,
  input[type="password"]::-ms-clear { display: none !important; }
</style>
</head>
<body class="bg-background text-on-surface antialiased min-h-screen flex flex-col">
    <main class="flex-grow flex items-center justify-center px-4 md:px-8 py-12 relative overflow-hidden">
        <div class="absolute inset-0 pointer-events-none opacity-[0.02]" style="background-image: radial-gradient(#000000 1px, transparent 0); background-size: 40px 40px;"></div>
        @yield('content')
    </main>
</body>
</html>
