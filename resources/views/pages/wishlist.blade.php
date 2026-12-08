@extends('layouts.app')
@section('title', 'My Wishlist')

@section('content')
@include('partials.crumbs', ['crumbs' => [
    ['label' => 'Home', 'url' => route('home')],
    ['label' => 'My Account'],
]])

<div class="container-site pb-16 grid lg:grid-cols-[260px_1fr] gap-6 items-start mt-4">
    @include('partials.account-nav')
    <div>
        <h2 class="text-xl font-semibold">My Wishlist</h2>
        <p class="text-sm text-slate-500">Your favourite printing products, saved for later</p>

        @if (empty($items))
            <div class="card mt-5 p-12 text-center">
                <div class="mx-auto size-16 rounded-full bg-[#f4f7fb] grid place-items-center text-[#2c4470]">
                    <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M13 21s-7-4.4-7-9.8A4.2 4.2 0 0113 8a4.2 4.2 0 017 3.2C20 16.6 13 21 13 21z"/></svg>
                </div>
                <h3 class="font-serif text-2xl mt-5">Your wishlist is empty</h3>
                <p class="mt-2 text-sm text-slate-500">Save products you love and find them here whenever you are ready.</p>
                <a href="{{ route('shop') }}" class="btn btn-green mt-6 h-11 px-6">Browse products</a>
            </div>
        @else
            <div class="mt-5 space-y-4">
                @foreach ($items as $item)
                    <article class="card p-4 flex flex-wrap items-center gap-4">
                        <img src="{{ asset($item['image']) }}" alt="{{ $item['name'] }}" class="size-20 rounded-xl object-cover">
                        <div class="flex-1 min-w-[180px]">
                            <p class="text-[11px] tracking-widest uppercase text-slate-400">{{ $item['category_label'] }}</p>
                            <a href="{{ route('product', ['slug' => $item['slug']]) }}" class="font-semibold hover:text-[#2c4470]">{{ $item['name'] }}</a>
                            <p class="text-xs text-slate-500">{{ $item['title'] }}</p>
                            @if (!empty($item['options']))
                                <p class="text-xs text-slate-400">{{ $item['options'] }}</p>
                            @endif
                        </div>
                        <p class="font-medium">₹ {{ number_format($item['price']) }}</p>
                        <div class="flex flex-wrap gap-2">
                            <form action="{{ route('wishlist.cart') }}" method="post">
                                @csrf
                                <input type="hidden" name="slug" value="{{ $item['slug'] }}">
                                <button type="submit" class="btn btn-navy h-10 px-4 text-sm">Add to Cart</button>
                            </form>
                            <form action="{{ route('wishlist.remove') }}" method="post">
                                @csrf
                                <input type="hidden" name="slug" value="{{ $item['slug'] }}">
                                <button type="submit" class="btn btn-outline h-10 px-4 text-sm">Remove</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
