@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
@include('partials.crumbs', ['crumbs' => [
    ['label' => 'Home', 'url' => route('home')],
    ['label' => 'My Cart', 'url' => route('cart')],
    ['label' => 'Checkout'],
]])

<div class="container-site pb-16 grid lg:grid-cols-[1.25fr_.75fr] gap-8 items-start mt-4">
    <div>
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold">Add Delivery Address</h2>
            <a href="{{ route('register') }}" class="text-sm text-sky-600">Sign Up</a>
        </div>
        <form class="grid md:grid-cols-2 gap-3 mt-4">
            <input class="input" placeholder="First Name">
            <input class="input" placeholder="Last Name">
            <input class="input md:col-span-2" placeholder="Door No / Street">
            <input class="input md:col-span-2" placeholder="Area">
            <input class="input" placeholder="City">
            <input class="input" placeholder="ZIP Code">
            <input class="input md:col-span-2" placeholder="Mobile Number">
            <input class="input md:col-span-2" placeholder="Alternate Mobile Number">
        </form>

        <h2 class="text-xl font-semibold mt-10 mb-4">Delivery Address</h2>
        <div class="space-y-4">
            @foreach ($addresses as $address)
                <label class="card p-5 flex gap-4 cursor-pointer {{ $address['selected'] ? 'ring-2 ring-[#2c4470]/30' : '' }}">
                    <div class="flex-1">
                        <div class="flex justify-between">
                            <p class="font-medium text-[#2c4470]">Delivery Address</p>
                            <input type="radio" name="addr" {{ $address['selected'] ? 'checked' : '' }} class="accent-[#2c4470]">
                        </div>
                        <div class="grid grid-cols-2 gap-4 mt-3 text-sm">
                            <div><p class="text-slate-400 text-xs">Full Name</p><p>{{ $address['name'] }}</p></div>
                            <div><p class="text-slate-400 text-xs">Mobile Number</p><p>{{ $address['mobile'] }}</p></div>
                        </div>
                        <p class="text-slate-400 text-xs mt-3">Address</p>
                        <p class="text-sm">{{ $address['address'] }}</p>
                    </div>
                </label>
            @endforeach
        </div>

        <h2 class="text-xl font-semibold mt-10 mb-4">Payment Method</h2>
        <div class="space-y-3">
            <label class="card p-4 flex items-center justify-between cursor-pointer">
                <span class="flex items-center gap-3"><input type="radio" name="pay" checked class="accent-[#2c4470]"><span><b>UPI</b><br><span class="text-xs text-slate-500">Pay using GPay, PhonePe, Paytm etc.</span></span></span>
                <img src="{{ asset('images/payments/upi.png') }}" alt="UPI" class="h-8">
            </label>
            <label class="card p-4 flex items-center justify-between cursor-pointer">
                <span class="flex items-center gap-3"><input type="radio" name="pay" class="accent-[#2c4470]"><span><b>Credit / Debit Card</b><br><span class="text-xs text-slate-500">Visa, Mastercard, RuPay</span></span></span>
                <span class="text-xs font-bold tracking-widest text-slate-500">VISA</span>
            </label>
            <label class="card p-4 flex items-center justify-between cursor-pointer">
                <span class="flex items-center gap-3"><input type="radio" name="pay" class="accent-[#2c4470]"><span><b>Net Banking</b><br><span class="text-xs text-slate-500">All major banks supported</span></span></span>
                <span class="size-8 rounded-full bg-slate-100 grid place-items-center text-[#2c4470] text-xs font-bold">NB</span>
            </label>
        </div>
    </div>

    <aside class="card p-6">
        <h2 class="font-serif text-2xl text-center">Order Summary</h2>
        <div class="mt-6 space-y-4">
            @foreach (array_slice($items, 0, 2) as $item)
                <div class="flex gap-3">
                    <img src="{{ asset($item['image']) }}" class="size-16 rounded-lg object-cover" alt="">
                    <div class="text-sm">
                        <p class="font-medium">{{ $item['name'] }}</p>
                        <p class="text-xs text-slate-500">{{ $item['meta'] }}</p>
                        <p>₹ {{ number_format($item['price']) }} · Qty : {{ $item['qty'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
        <dl class="mt-6 space-y-3 text-sm">
            <div class="flex justify-between"><dt>Subtotal ( 3 Items )</dt><dd>₹ 2,800</dd></div>
            <div class="flex justify-between"><dt>Shipping</dt><dd>₹ 80</dd></div>
            <div class="flex justify-between"><dt>Tax ( 18 % )</dt><dd>₹ 518</dd></div>
            <div class="flex justify-between font-semibold text-base pt-3 border-t border-dashed"><dt>Total Amount</dt><dd>₹3,398</dd></div>
        </dl>
        <form action="{{ route('checkout.place') }}" method="post">
            @csrf
            <button class="btn btn-navy w-full h-12 mt-6">Buy Now</button>
        </form>
    </aside>
</div>
@endsection
