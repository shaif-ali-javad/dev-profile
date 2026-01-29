<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $title ?? ($p['name'] . ' | ' . $p['role']) }}</title>

  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-zinc-950 text-zinc-100">
<header class="sticky top-0 z-50 border-b border-white/10 bg-zinc-950/70 backdrop-blur">
  <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3">
    <a href="{{ route('profile') }}" class="font-semibold tracking-tight">
      {{ $p['name'] }}
      <span class="text-zinc-400 font-normal hidden sm:inline">/ {{ $p['role'] }}</span>
    </a>

    <nav class="flex items-center gap-1 text-sm">
      <a class="rounded-lg px-3 py-2 hover:bg-white/5 {{ request()->routeIs('profile') ? 'bg-white/10' : '' }}"
         href="{{ route('profile') }}">Profile</a>
      <a class="rounded-lg px-3 py-2 hover:bg-white/5 {{ request()->routeIs('projects') ? 'bg-white/10' : '' }}"
         href="{{ route('projects') }}">Projects</a>
      <a class="rounded-lg px-3 py-2 hover:bg-white/5 {{ request()->routeIs('contact') ? 'bg-white/10' : '' }}"
         href="{{ route('contact') }}">Contact</a>
    </nav>
  </div>
</header>

@yield('content')

<footer class="border-t border-white/10">
  <div class="mx-auto max-w-6xl px-4 py-10 text-sm text-zinc-400">
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
      <p>© {{ date('Y') }} {{ $p['name'] }}</p>
      <p class="text-zinc-500">Built with Laravel • Tailwind</p>
    </div>
  </div>
</footer>
</body>
</html>