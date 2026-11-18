@extends('layouts.app')
@section('title', $title)

@section('content')
@include('partials.crumbs', ['crumbs' => [
    ['label' => 'Home', 'url' => route('home')],
    ['label' => $crumb],
]])

<article class="container-site pb-16 max-w-4xl">
    <p class="text-sm text-slate-400 mt-4">Last Updated: {{ $updated }}</p>
    <h1 class="font-serif text-4xl mt-4">{{ $title }}</h1>
    <div class="mt-8 space-y-8">
        @foreach ($body as $block)
            <section>
                <h2 class="text-xl font-semibold">{{ $block['h'] }}</h2>
                <p class="mt-3 text-slate-600 leading-7">{{ $block['p'] }}</p>
            </section>
        @endforeach
    </div>
</article>
@endsection
