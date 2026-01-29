@extends('layouts.app', ['title' => $p['name'].' | Projects', 'p' => $p])

@section('content')
<section class="mx-auto max-w-6xl px-4 py-12">
  <h1 class="text-3xl font-semibold tracking-tight">Projects</h1>
  <p class="mt-2 text-zinc-400">Web builds and business platforms.</p>

  <div class="mt-8 space-y-4">
    @foreach($p['projects'] as $proj)
      <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
          <div>
            <h3 class="text-lg font-semibold">{{ $proj['name'] }}</h3>
            <div class="text-sm text-zinc-400">{{ $proj['subtitle'] }} • {{ $proj['year'] }}</div>
          </div>

          <div class="flex gap-3 text-sm">
            @if(!empty($proj['url']))
              <a class="underline underline-offset-4 hover:text-white" href="{{ $proj['url'] }}" target="_blank" rel="noreferrer">Live</a>
            @endif
            @if(!empty($proj['repo']))
              <a class="underline underline-offset-4 hover:text-white" href="{{ $proj['repo'] }}" target="_blank" rel="noreferrer">Repo</a>
            @endif
          </div>
        </div>

        <p class="mt-3 text-sm text-zinc-300">{{ $proj['desc'] }}</p>

        @if(!empty($proj['highlights']))
          <ul class="mt-3 list-disc space-y-1 pl-5 text-sm text-zinc-300">
            @foreach($proj['highlights'] as $h)
              <li>{{ $h }}</li>
            @endforeach
          </ul>
        @endif

        @if(!empty($proj['stack']))
          <div class="mt-4 flex flex-wrap gap-2">
            @foreach($proj['stack'] as $t)
              <span class="rounded-full border border-white/10 bg-zinc-950/40 px-3 py-1 text-xs">{{ $t }}</span>
            @endforeach
          </div>
        @endif
      </div>
    @endforeach
  </div>
</section>
@endsection