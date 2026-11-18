@extends('layouts.app')
@section('title', "Faq's")

@section('content')
@include('partials.crumbs', ['crumbs' => [
    ['label' => 'Home', 'url' => route('home')],
    ['label' => "Faq's"],
]])

<section class="container-site text-center pt-6 pb-16">
    <p class="text-[#30b054] tracking-[0.2em] text-sm font-semibold">FAQ</p>
    <h1 class="font-serif text-4xl md:text-5xl mt-3">Frequently Asked Questions</h1>
    <p class="mt-3 text-slate-500">Quick answers to common questions about our printing services.</p>

    <div class="max-w-3xl mx-auto text-left mt-12 space-y-10">
        @foreach ($faqs as $group => $items)
            <div>
                <h2 class="font-serif text-2xl text-center mb-5">{{ $group }}</h2>
                <div class="space-y-3">
                    @foreach ($items as $i => $faq)
                        <article class="faq-item card {{ $loop->iteration === 2 && $group === 'General Questions' ? 'is-open' : '' }}" data-faq>
                            <button class="w-full flex items-center justify-between px-5 py-4 text-left cursor-pointer">
                                <span class="font-medium">{{ $i+1 }}. {{ $faq['q'] }}</span>
                                <span class="text-xl leading-none">{{ $loop->iteration === 2 && $group === 'General Questions' ? '×' : '+' }}</span>
                            </button>
                            <div data-faq-panel @if(!($loop->iteration === 2 && $group === 'General Questions')) hidden @endif class="px-5 pb-4 text-sm text-slate-500">{{ $faq['a'] }}</div>
                        </article>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection
