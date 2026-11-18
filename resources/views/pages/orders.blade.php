@extends('layouts.app')
@section('title', 'My Orders')

@section('content')
@include('partials.crumbs', ['crumbs' => [
    ['label' => 'Home', 'url' => route('home')],
    ['label' => 'My Account'],
]])

<div class="container-site pb-16 grid lg:grid-cols-[260px_1fr] gap-6 items-start mt-4">
    @include('partials.account-nav')
    <div>
        <h2 class="text-xl font-semibold">My Order</h2>
        <p class="text-sm text-slate-500">Track and Manage all Your Orders in One Place</p>
        <div class="mt-5 space-y-4">
            @foreach ($orders as $order)
                <article class="card p-4 flex flex-wrap items-center gap-4">
                    <img src="{{ asset($order['image']) }}" class="size-20 rounded-xl object-cover" alt="">
                    <div class="flex-1 min-w-[180px]">
                        <p class="text-xs text-slate-400">ORDER #{{ $order['id'] }}</p>
                        <h3 class="font-semibold">{{ $order['name'] }}</h3>
                        <p class="text-xs text-slate-500">{{ $order['meta'] }}</p>
                    </div>
                    <div class="text-sm">
                        <p class="font-medium">₹ {{ number_format($order['price']) }}</p>
                        <p class="text-slate-500">Quantity {{ $order['qty'] }}</p>
                    </div>
                    @if ($order['status'] === 'In Progress')
                        <button type="button" data-drawer-open="track-drawer" class="btn btn-navy h-10 px-4 text-sm">Track Order</button>
                    @else
                        <div class="text-right">
                            <p class="text-emerald-600 text-sm font-medium">Completed</p>
                            <a href="{{ route('product', 'premium-visiting-card') }}" class="btn btn-navy h-10 px-4 text-sm mt-2">Re - Order</a>
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('modals')
<aside id="track-drawer" class="drawer overflow-y-auto">
    <div class="p-6 border-b border-slate-100 flex items-center justify-between">
        <div>
            <h2 class="text-xl font-semibold">Track Order</h2>
            <p class="text-xs text-emerald-600 font-semibold tracking-wide">IN PROGRESS</p>
        </div>
        <button type="button" data-drawer-close class="cursor-pointer">×</button>
    </div>
    <div class="p-6">
        <div class="flex gap-3">
            <img src="{{ asset('images/products/visiting-cards.jpg') }}" class="size-16 rounded-lg object-cover" alt="">
            <div class="text-sm">
                <p class="text-xs text-slate-400">ORDER #987654</p>
                <p class="font-medium">Visiting Cards</p>
                <p class="text-xs text-slate-500">90 × 54 mm · 300 GSM · Glossy</p>
                <p>₹ 2,000 · Qty : 100</p>
            </div>
        </div>
        <ol class="mt-8 space-y-6">
            @foreach ([
                ['Order Placed', '15 Aug · 11:42 AM', true],
                ['Order Packed', '15 Aug · 11:42 AM', true],
                ['Order Shipped', '20 Aug · 11:42 AM', true],
                ['Out For Delivery', '24 Aug · 11:42 AM', false],
                ['Delivered', 'Awaited', false],
            ] as $step)
                <li class="flex gap-3">
                    <span class="size-6 rounded-full grid place-items-center {{ $step[2] ? 'bg-[#30b054] text-white' : 'border border-slate-300' }}">
                        @if($step[2]) ✓ @endif
                    </span>
                    <div>
                        <p class="font-medium">{{ $step[0] }}</p>
                        <p class="text-xs text-slate-500">{{ $step[1] }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    </div>
</aside>
@endpush
