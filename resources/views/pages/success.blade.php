@extends('layouts.app')
@section('title', 'Order Placed')

@section('content')
<div class="container-site py-20 text-center max-w-2xl">
    <div class="mx-auto size-24 rounded-full bg-[#30b054] text-white grid place-items-center" style="clip-path: polygon(50% 0%, 61% 10%, 75% 6%, 79% 20%, 92% 25%, 88% 39%, 100% 50%, 88% 61%, 92% 75%, 79% 80%, 75% 94%, 61% 90%, 50% 100%, 39% 90%, 25% 94%, 21% 80%, 8% 75%, 12% 61%, 0% 50%, 12% 39%, 8% 25%, 21% 20%, 25% 6%, 39% 10%)">
        <svg width="42" height="42" fill="none" stroke="white" stroke-width="3"><path d="M10 22l8 8 16-18"/></svg>
    </div>

    <h1 class="font-serif text-4xl mt-8 text-[#2c4470]">Your Order Placed Successfully!</h1>
    <p class="mt-4 text-slate-500">Thank you for your order. We have received it and will start processing it shortly. A confirmation email with all the details is on its way.</p>

    @if ($order)
        <div class="card mt-8 p-6 text-left">
            <div class="pb-4 border-b border-slate-100">
                <p class="font-serif text-2xl text-[#2c4470]">Order #{{ $order['id'] }}</p>
            </div>
            <dl class="mt-4 grid sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <dt class="text-xs text-slate-400">Date</dt>
                    <dd class="font-medium mt-1">{{ $order['date'] }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-400">Total</dt>
                    <dd class="font-medium mt-1">₹ {{ number_format($order['total']) }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-400">Payment Method</dt>
                    <dd class="font-medium mt-1">{{ $order['payment'] }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-400">Items</dt>
                    <dd class="font-medium mt-1">{{ $order['items'] }} {{ $order['items'] === 1 ? 'item' : 'items' }}</dd>
                </div>
            </dl>
        </div>
    @endif

    <div class="mt-8 flex flex-col sm:flex-row gap-3 justify-center">
        <a href="{{ route('orders') }}" class="btn btn-navy h-11 px-6">Track Your Order</a>
        <a href="{{ route('shop') }}" class="btn btn-outline h-11 px-6">Continue Shopping</a>
    </div>
</div>
@endsection
