@extends('layouts.app', ['title' => $p['name'].' | Contact', 'p' => $p])

@section('content')
<section class="mx-auto max-w-6xl px-4 py-12">
  <h1 class="text-3xl font-semibold tracking-tight">Contact</h1>
  <p class="mt-2 text-zinc-400">Let’s build something.</p>

  <div class="mt-6 grid gap-4 md:grid-cols-2">
    <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
      <div class="text-sm text-zinc-400">Email</div>
      <a class="mt-1 block text-lg font-semibold underline underline-offset-4"
         href="mailto:{{ $p['contact']['email'] }}">
        {{ $p['contact']['email'] }}
      </a>
    </div>

    <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
      <div class="text-sm text-zinc-400">Phone</div>
      <a class="mt-1 block text-lg font-semibold underline underline-offset-4"
         href="tel:{{ preg_replace('/\s+/', '', $p['contact']['phone']) }}">
        {{ $p['contact']['phone'] }}
      </a>
    </div>
  </div>
</section>
@endsection