@extends('layouts.app')
@section('title', 'My Cart')

@section('content')
@include('partials.crumbs', ['crumbs' => [
    ['label' => 'Home', 'url' => route('home')],
    ['label' => 'My Cart'],
]])

@if (session('cart_status'))
    <div class="container-site mt-4">
        <div class="rounded-2xl bg-emerald-50 text-emerald-700 text-sm px-4 py-3">{{ session('cart_status') }}</div>
    </div>
@endif

@if ($errors->any())
    <div class="container-site mt-4">
        <div class="rounded-2xl bg-rose-50 text-rose-600 text-sm px-4 py-3">{{ $errors->first() }}</div>
    </div>
@endif

<div class="container-site pb-16 grid lg:grid-cols-[1.4fr_.8fr] gap-6 items-start mt-4">
    <section class="card p-5">
        <div class="flex items-center justify-between mb-4">
            <p class="flex items-center gap-2 text-sm font-medium">
                <input type="checkbox" checked class="size-4 accent-[#2c4470] rounded" aria-label="Select all">
                Product Details
            </p>
            <a href="{{ route('shop') }}" class="btn btn-outline h-9 px-4 text-sm">Continue Shopping</a>
        </div>

        @if (empty($items))
            <div class="py-16 text-center">
                <div class="mx-auto size-16 rounded-full bg-[#f4f7fb] grid place-items-center text-[#2c4470]">
                    <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M5 7h14l-1.5 12h-11L5 7z"/><path d="M9 7V6a3 3 0 016 0v1"/></svg>
                </div>
                <h2 class="font-serif text-2xl mt-5">Your cart is empty</h2>
                <p class="mt-2 text-sm text-slate-500">Add some printed products to get started with your order.</p>
                <a href="{{ route('shop') }}" class="btn btn-green mt-6 h-11 px-6">Browse products</a>
            </div>
        @else
            <div class="divide-y divide-slate-100">
                @foreach ($items as $item)
                    <article class="py-4 flex flex-wrap items-center gap-4">
                        <form action="{{ route('cart.update') }}" method="post" class="flex flex-1 min-w-[260px] items-center gap-4">
                            @csrf
                            <input type="hidden" name="index" value="{{ $item['index'] }}">
                            <input type="checkbox" checked class="size-4 accent-[#2c4470] rounded" aria-label="Select {{ $item['name'] }}">
                            <img src="{{ asset($item['image']) }}" alt="{{ $item['name'] }}" class="size-20 rounded-xl object-cover">
                            <div class="flex-1 min-w-[140px]">
                                <a href="{{ route('product', ['slug' => $item['slug']]) }}" class="font-semibold hover:text-[#2c4470]">{{ $item['name'] }}</a>
                                <p class="text-xs text-slate-500">{{ $item['meta'] }}</p>
                                @if (!empty($item['options']))
                                    <p class="text-xs text-slate-400">{{ $item['options'] }}</p>
                                @endif
                                @if (isset($item['pieces']) && $item['pieces'] !== null && $item['pieces'] !== '')
                                    <p class="text-xs text-slate-400">Print qty: {{ $item['pieces'] }}</p>
                                @endif
                                @if (!empty($item['artwork']))
                                    <p class="text-xs text-emerald-600 mt-1 inline-flex items-center gap-1">
                                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M8 11V3M5 6l3-3 3 3M3 13h10"/></svg>
                                        Artwork: <a href="{{ asset($item['artwork']) }}" target="_blank" rel="noopener" class="underline">{{ $item['artwork_name'] ?? 'view file' }}</a>
                                    </p>
                                @endif
                                <p class="mt-1 text-sm text-slate-500">Unit <span class="font-medium text-slate-800">₹ {{ number_format($item['unit_price']) }}</span></p>
                                <button type="submit" class="mt-1 text-xs text-[#2c4470] underline cursor-pointer">Update</button>
                            </div>
                            <div class="flex items-center gap-3" data-qty>
                                <button type="button" data-minus class="size-8 rounded-full border border-slate-200 cursor-pointer" aria-label="Decrease quantity">-</button>
                                <input type="number" name="qty" min="1" value="{{ $item['qty'] }}" class="input w-14 h-9 p-0 text-center">
                                <button type="button" data-plus class="size-8 rounded-full border border-slate-200 cursor-pointer" aria-label="Increase quantity">+</button>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold">₹ {{ number_format($item['line_total']) }}</p>
                                <p class="text-xs text-slate-400">Line total</p>
                            </div>
                        </form>

                        <div class="flex flex-col gap-2 items-start">
                            <form action="{{ route('cart.wishlist') }}" method="post">
                                @csrf
                                <input type="hidden" name="index" value="{{ $item['index'] }}">
                                <button type="submit" class="text-xs text-[#2c4470] hover:underline cursor-pointer">Move to Wishlist</button>
                            </form>
                            <form action="{{ route('cart.remove') }}" method="post">
                                @csrf
                                <input type="hidden" name="index" value="{{ $item['index'] }}">
                                <button type="submit" class="text-xs text-rose-500 hover:underline cursor-pointer inline-flex items-center gap-1" aria-label="Remove {{ $item['name'] }}">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 6h10M7 6V5h4v1M6 6l.7 9h4.6L12 6"/></svg>
                                    Remove
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    <aside class="card p-6">
        <h2 class="font-serif text-2xl text-center">Order Summary</h2>
        <dl class="mt-6 space-y-3 text-sm">
            <div class="flex justify-between">
                <dt>Subtotal ( {{ $totals['units'] }} items )</dt>
                <dd>₹ {{ number_format($totals['subtotal']) }}</dd>
            </div>
            <div class="flex justify-between">
                <dt>Shipping</dt>
                <dd>₹ {{ number_format($totals['shipping']) }}</dd>
            </div>
            <div class="flex justify-between">
                <dt>Tax</dt>
                <dd>₹ {{ number_format($totals['tax']) }}</dd>
            </div>
            <div class="flex justify-between font-semibold text-base pt-3 border-t border-dashed border-slate-200">
                <dt>Total Amount</dt>
                <dd>₹ {{ number_format($totals['total']) }}</dd>
            </div>
        </dl>
        <p class="mt-3 text-xs text-slate-400">{{ $totals['count'] }} lines in cart</p>
        @if (!empty($items))
            <a href="{{ route('checkout') }}" class="btn btn-navy w-full h-12 mt-6">Buy Now</a>
        @else
            <a href="{{ route('shop') }}" class="btn btn-green w-full h-12 mt-6">Start Shopping</a>
        @endif
    </aside>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('[data-qty]').forEach(function (stepper) {
    var input = stepper.querySelector('input[name="qty"]');
    var minus = stepper.querySelector('[data-minus]');
    var plus = stepper.querySelector('[data-plus]');
    var form = stepper.closest('form');
    if (!input || !form) return;
    if (minus) {
        minus.addEventListener('click', function () {
            input.value = Math.max(1, (parseInt(input.value, 10) || 1) - 1);
            form.requestSubmit();
        });
    }
    if (plus) {
        plus.addEventListener('click', function () {
            input.value = (parseInt(input.value, 10) || 1) + 1;
            form.requestSubmit();
        });
    }
});
</script>
@endpush
