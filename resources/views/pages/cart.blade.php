@extends('layouts.app')
@section('title', 'My Cart')

@section('content')
@include('partials.crumbs', ['crumbs' => [
    ['label' => 'Home', 'url' => route('home')],
    ['label' => 'My Cart'],
]])

@php
    $subtotal = 2800;
    $shipping = 80;
    $tax = 518;
    $total = 3398;
@endphp

<div class="container-site pb-16 grid lg:grid-cols-[1.4fr_.8fr] gap-6 items-start mt-4">
    <section class="card p-5">
        <div class="flex items-center justify-between mb-4">
            <label class="flex items-center gap-2 text-sm font-medium"><input type="checkbox" checked class="size-4 accent-[#2c4470] rounded"> Product Details</label>
            <a href="{{ route('wishlist') }}" class="btn btn-green h-9 px-4 text-sm">Move to Wishlist</a>
        </div>
        <div class="divide-y divide-slate-100">
            @foreach ($items as $item)
                <article class="py-4 flex gap-4 items-center">
                    <input type="checkbox" checked class="size-4 accent-[#2c4470]">
                    <img src="{{ asset($item['image']) }}" alt="" class="size-20 rounded-xl object-cover">
                    <div class="flex-1">
                        <h3 class="font-semibold">{{ $item['name'] }}</h3>
                        <p class="text-xs text-slate-500">{{ $item['meta'] }}</p>
                        <p class="mt-1 font-medium">₹ {{ number_format($item['price']) }}</p>
                    </div>
                    <div class="flex items-center gap-3" data-qty>
                        <button type="button" data-minus class="size-8 rounded-full border border-slate-200 cursor-pointer">-</button>
                        <input value="{{ $item['count'] }}" class="w-8 text-center outline-none">
                        <button type="button" data-plus class="size-8 rounded-full border border-slate-200 cursor-pointer">+</button>
                    </div>
                    <button class="text-rose-500 cursor-pointer" aria-label="Remove">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 6h10M7 6V5h4v1M6 6l.7 9h4.6L12 6"/></svg>
                    </button>
                </article>
            @endforeach
        </div>
    </section>

    <aside class="card p-6">
        <h2 class="font-serif text-2xl text-center">Order Summary</h2>
        <dl class="mt-6 space-y-3 text-sm">
            <div class="flex justify-between"><dt>Subtotal ( 3 Items )</dt><dd>₹ {{ number_format($subtotal) }}</dd></div>
            <div class="flex justify-between"><dt>Shipping</dt><dd>₹ {{ number_format($shipping) }}</dd></div>
            <div class="flex justify-between"><dt>Tax ( 18 % )</dt><dd>₹ {{ number_format($tax) }}</dd></div>
            <div class="flex justify-between font-semibold text-base pt-3 border-t border-dashed border-slate-200"><dt>Total Amount</dt><dd>₹{{ number_format($total) }}</dd></div>
        </dl>
        <a href="{{ route('checkout') }}" class="btn btn-navy w-full h-12 mt-6">Buy Now</a>
    </aside>
</div>
@endsection
