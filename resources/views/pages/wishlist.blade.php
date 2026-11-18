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
        <p class="text-sm text-slate-500">Your Favorite Printing Products, Saved for Later</p>
        <div class="mt-5 space-y-4">
            @foreach ($items as $item)
                <article class="card p-4 flex flex-wrap items-center gap-4">
                    <img src="{{ asset($item['image']) }}" class="size-20 rounded-xl object-cover" alt="">
                    <div class="flex-1">
                        <p class="text-[11px] tracking-widest uppercase text-slate-400">{{ $item['category_label'] }}</p>
                        <h3 class="font-semibold">{{ $item['name'] }}</h3>
                        <p class="text-xs text-slate-500">90 × 54 mm · 300 GSM · Glossy</p>
                    </div>
                    <p class="font-medium">₹ {{ number_format($item['price']) }}</p>
                    <a href="{{ route('product', $item['slug']) }}" class="btn btn-navy h-10 px-4 text-sm">Add to Cart</a>
                </article>
            @endforeach
        </div>
    </div>
</div>
@endsection
