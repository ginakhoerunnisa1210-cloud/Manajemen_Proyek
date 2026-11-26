<!DOCTYPE html>
<html lang="id" class="light">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<meta name="csrf-token" content="{{ csrf_token() }}"/>
<title>@yield('title', 'TukangAja') | Sistem Informasi Kontraktor</title>

<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>

<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
@include('layouts.partials.tailwind-config')

<style>
  [x-cloak] { display: none !important; }

  body { font-family: 'Hanken Grotesk', sans-serif; }
  .material-symbols-outlined { font-variation-settings: 'FILL' 0; }
</style>

<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
@stack('styles')
</head>
<body class="bg-background text-on-surface antialiased min-h-screen flex">

@include('layouts.partials.sidebar')

<div class="flex-1 min-w-0 flex flex-col md:ml-[260px] min-h-screen">
    @include('layouts.partials.topbar')

    <main class="flex-1 min-w-0 w-full p-6 lg:p-8">
        @include('components.notification')

        @yield('content')
    </main>
</div>

@include('components.modal')

@stack('scripts')
</body>
</html>
