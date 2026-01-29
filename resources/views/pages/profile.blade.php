@extends('layouts.app', ['title' => $p['name'].' | Profile', 'p' => $p])

@section('content')
<section class="relative">
  <div class="pointer-events-none absolute inset-0">
    <div class="absolute -top-24 left-1/2 h-72 w-[36rem] -translate-x-1/2 rounded-full bg-indigo-500/20 blur-3xl"></div>
    <div class="absolute top-40 right-0 h-72 w-72 rounded-full bg-cyan-500/10 blur-3xl"></div>
  </div>

  <div class="relative mx-auto max-w-6xl px-4 py-12 md:py-16">
    <p class="text-sm text-zinc-400">{{ $p['location'] }}</p>
    <h1 class="mt-2 text-4xl font-semibold tracking-tight md:text-5xl">{{ $p['name'] }}</h1>
    <p class="mt-2 text-zinc-300">{{ $p['role'] }}</p>
    <p class="mt-4 max-w-3xl text-zinc-300">{{ $p['summary'] }}</p>

    <div class="mt-6 flex flex-wrap gap-3">
      <a href="{{ route('projects') }}"
         class="rounded-xl bg-white px-4 py-2 text-sm font-semibold text-zinc-950 hover:bg-zinc-200">
        View Projects
      </a>

      <a href="mailto:{{ $p['contact']['email'] }}"
         class="rounded-xl border border-white/15 px-4 py-2 text-sm font-semibold hover:bg-white/5">
        {{ $p['contact']['email'] }}
      </a>

      <a href="tel:{{ preg_replace('/\s+/', '', $p['contact']['phone']) }}"
         class="rounded-xl border border-white/15 px-4 py-2 text-sm font-semibold hover:bg-white/5">
        {{ $p['contact']['phone'] }}
      </a>

      @if(!empty($p['links']['github']))
        <a href="{{ $p['links']['github'] }}" target="_blank" rel="noreferrer"
           class="rounded-xl border border-white/15 px-4 py-2 text-sm font-semibold hover:bg-white/5">
          GitHub
        </a>
      @endif

      @if(!empty($p['links']['linkedin']))
        <a href="{{ $p['links']['linkedin'] }}" target="_blank" rel="noreferrer"
           class="rounded-xl border border-white/15 px-4 py-2 text-sm font-semibold hover:bg-white/5">
          LinkedIn
        </a>
      @endif
    </div>
  </div>
</section>

<section class="mx-auto max-w-6xl px-4 pb-14">
  <div class="grid gap-4 md:grid-cols-2">
    {{-- Skills --}}
    <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
      <h2 class="text-sm font-semibold text-zinc-200">Technical Skills</h2>

      <div class="mt-4 space-y-4 text-sm text-zinc-300">
        <div>
          <div class="text-zinc-400">Frontend</div>
          <div class="mt-2 flex flex-wrap gap-2">
            @foreach($p['skills']['frontend'] as $s)
              <span class="rounded-full border border-white/10 bg-zinc-950/40 px-3 py-1 text-xs">{{ $s }}</span>
            @endforeach
          </div>
        </div>

        <div>
          <div class="text-zinc-400">Backend</div>
          <div class="mt-2 flex flex-wrap gap-2">
            @foreach($p['skills']['backend'] as $s)
              <span class="rounded-full border border-white/10 bg-zinc-950/40 px-3 py-1 text-xs">{{ $s }}</span>
            @endforeach
          </div>
        </div>

        <div>
          <div class="text-zinc-400">Databases</div>
          <div class="mt-2 flex flex-wrap gap-2">
            @foreach($p['skills']['databases'] as $s)
              <span class="rounded-full border border-white/10 bg-zinc-950/40 px-3 py-1 text-xs">{{ $s }}</span>
            @endforeach
          </div>
        </div>

        <div>
          <div class="text-zinc-400">Tools</div>
          <div class="mt-2 flex flex-wrap gap-2">
            @foreach($p['skills']['tools'] as $s)
              <span class="rounded-full border border-white/10 bg-zinc-950/40 px-3 py-1 text-xs">{{ $s }}</span>
            @endforeach
          </div>
        </div>
      </div>
    </div>

    {{-- Education + Languages + Soft skills --}}
    <div class="space-y-4">
      <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
        <h2 class="text-sm font-semibold text-zinc-200">Education</h2>
        <div class="mt-3 text-zinc-300">
          <div class="font-semibold">{{ $p['education']['degree'] }}</div>
          <div class="text-sm text-zinc-400">{{ $p['education']['college'] }} • {{ $p['education']['period'] }}</div>

          <div class="mt-3 text-sm text-zinc-300">
            <div class="text-zinc-400">Relevant Coursework</div>
            <ul class="mt-2 list-disc pl-5 space-y-1">
              @foreach($p['education']['coursework'] as $c)
                <li>{{ $c }}</li>
              @endforeach
            </ul>
          </div>
        </div>
      </div>

      <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
        <h2 class="text-sm font-semibold text-zinc-200">Soft Skills</h2>
        <ul class="mt-3 list-disc pl-5 text-sm text-zinc-300 space-y-1">
          @foreach($p['soft_skills'] as $s)
            <li>{{ $s }}</li>
          @endforeach
        </ul>
      </div>

      <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
        <h2 class="text-sm font-semibold text-zinc-200">Languages</h2>
        <div class="mt-3 flex flex-wrap gap-2">
          @foreach($p['languages'] as $l)
            <span class="rounded-full border border-white/10 bg-zinc-950/40 px-3 py-1 text-xs">{{ $l }}</span>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</section>

<section class="mx-auto max-w-6xl px-4 pb-14">
  <h2 class="text-sm font-semibold text-zinc-200">Professional Experience</h2>

  <div class="mt-4 space-y-4">
    @foreach($p['experience'] as $job)
      <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
        <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
          <div class="font-semibold">{{ $job['title'] }} — {{ $job['company'] }}</div>
          <div class="text-sm text-zinc-400">{{ $job['period'] }}</div>
        </div>
        <ul class="mt-3 list-disc space-y-1 pl-5 text-sm text-zinc-300">
          @foreach($job['bullets'] as $b)
            <li>{{ $b }}</li>
          @endforeach
        </ul>
      </div>
    @endforeach
  </div>
</section>

<section class="mx-auto max-w-6xl px-4 pb-16">
  <div class="flex items-end justify-between gap-4">
    <h2 class="text-sm font-semibold text-zinc-200">Featured Projects</h2>
    <a class="text-sm text-zinc-300 underline underline-offset-4 hover:text-white" href="{{ route('projects') }}">
      View all
    </a>
  </div>

  <div class="mt-4 grid gap-4 md:grid-cols-2">
    @foreach(array_slice($p['projects'], 0, 2) as $proj)
      <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
        <div class="flex items-start justify-between gap-3">
          <div>
            <div class="font-semibold">{{ $proj['name'] }}</div>
            <div class="text-sm text-zinc-400">{{ $proj['subtitle'] }} • {{ $proj['year'] }}</div>
          </div>
          <a class="text-sm underline underline-offset-4" href="{{ $proj['url'] }}" target="_blank" rel="noreferrer">
            Live
          </a>
        </div>
        <p class="mt-3 text-sm text-zinc-300">{{ $proj['desc'] }}</p>
      </div>
    @endforeach
  </div>
</section>
@endsection