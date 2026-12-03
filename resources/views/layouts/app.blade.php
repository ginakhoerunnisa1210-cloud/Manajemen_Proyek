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

  /* ── Sidebar transition ── */
  #app-sidebar { transition: width 0.25s ease, transform 0.25s ease; }
  #app-sidebar .sidebar-text { transition: opacity 0.15s ease, width 0.25s ease; }

  /* ── Zebra stripe global untuk semua tabel ── */
  table tbody tr:nth-child(even) > td,
  table tbody tr:nth-child(even) > th {
    background-color: #f5f6f7;
  }
  table tbody tr:nth-child(odd) > td,
  table tbody tr:nth-child(odd) > th {
    background-color: #ffffff;
  }
  table tbody tr:hover > td,
  table tbody tr:hover > th {
    background-color: #e8eaeb;
    transition: background-color 0.1s;
  }
  table tbody tr[class*="bg-"] > td,
  table tbody tr[class*="bg-"] > th {
    background-color: inherit;
  }
  table tbody tr > td,
  table tbody tr > th {
    border-bottom: 1px solid #e7e8e9;
  }
  table tbody tr:last-child > td,
  table tbody tr:last-child > th {
    border-bottom: none;
  }
  table tbody tr:nth-child(even) > td[class*="sticky"],
  table tbody tr:nth-child(even) > th[class*="sticky"] {
    background-color: #f5f6f7;
  }
  table tbody tr:nth-child(odd) > td[class*="sticky"],
  table tbody tr:nth-child(odd) > th[class*="sticky"] {
    background-color: #ffffff;
  }
  table tfoot tr > td,
  table tfoot tr > th {
    background-color: inherit;
  }
</style>

<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
@stack('styles')
</head>
<body class="bg-background text-on-surface antialiased min-h-screen flex overflow-x-hidden">

@include('layouts.partials.sidebar')

<div id="main-content" class="flex-1 min-w-0 flex flex-col min-h-screen overflow-x-hidden">
    @include('layouts.partials.topbar')

    <main class="flex-1 min-w-0 w-full overflow-x-hidden p-4 md:p-6 lg:p-8">
        @include('components.notification')

        @yield('content')
    </main>
</div>

@include('components.modal')

@stack('scripts')
</body>
</html>
