@extends('layouts.app')
@section('title', 'Order Placed')

@section('content')
<div class="container-site py-20 text-center max-w-2xl">
    <div class="mx-auto size-24 rounded-full bg-[#30b054] text-white grid place-items-center" style="clip-path: polygon(50% 0%, 61% 10%, 75% 6%, 79% 20%, 92% 25%, 88% 39%, 100% 50%, 88% 61%, 92% 75%, 79% 80%, 75% 94%, 61% 90%, 50% 100%, 39% 90%, 25% 94%, 21% 80%, 8% 75%, 12% 61%, 0% 50%, 12% 39%, 8% 25%, 21% 20%, 25% 6%, 39% 10%)">
        <svg width="42" height="42" fill="none" stroke="white" stroke-width="3"><path d="M10 22l8 8 16-18"/></svg>
    </div>
    <h1 class="font-serif text-4xl mt-8 text-[#2c4470]">Your Order Placed Successfully !</h1>
    <p class="mt-4 text-slate-500">We've received your order and will start processing it shortly. You will receive an order confirmation email with all the details.</p>
    <p class="mt-4 text-sm text-slate-400">06 Oct 2026, 03:45 PM</p>
    <div class="mt-8 flex flex-col sm:flex-row gap-3 justify-center">
        <a href="{{ route('orders') }}" class="btn btn-navy h-11 px-6">Track Your Order</a>
        <a href="{{ route('shop') }}" class="btn btn-outline h-11 px-6">Continue Shopping</a>
    </div>
</div>
@endsection
