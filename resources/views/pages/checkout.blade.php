@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
@include('partials.crumbs', ['crumbs' => [
    ['label' => 'Home', 'url' => route('home')],
    ['label' => 'My Cart', 'url' => route('cart')],
    ['label' => 'Checkout'],
]])

@if ($errors->any())
    <div class="container-site mt-4">
        <div class="rounded-2xl bg-rose-50 text-rose-600 text-sm px-4 py-3">{{ $errors->first() }}</div>
    </div>
@endif

<form action="{{ route('checkout.place') }}" method="post" class="container-site pb-16 grid lg:grid-cols-[1.25fr_.75fr] gap-8 items-start mt-4">
    @csrf
    <div>
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold">Add Delivery Address</h2>
            <a href="{{ route('register') }}" class="text-sm text-sky-600">Sign Up</a>
        </div>
        <div class="grid md:grid-cols-2 gap-3 mt-4">
            <input class="input" name="first_name" value="{{ old('first_name') }}" placeholder="First Name">
            <input class="input" name="last_name" value="{{ old('last_name') }}" placeholder="Last Name">
            <input class="input md:col-span-2" name="street" value="{{ old('street') }}" placeholder="Door No / Street">
            <input class="input md:col-span-2" name="area" value="{{ old('area') }}" placeholder="Area">
            <input class="input" name="city" value="{{ old('city') }}" placeholder="City">
            <input class="input" name="zip" value="{{ old('zip') }}" placeholder="ZIP Code">
            <input class="input md:col-span-2" name="mobile" value="{{ old('mobile') }}" placeholder="Mobile Number">
            <input class="input md:col-span-2" name="alt_mobile" value="{{ old('alt_mobile') }}" placeholder="Alternate Mobile Number">
        </div>
        <p class="mt-2 text-xs text-slate-400">Fill the form above to save a new address, or pick a saved address below.</p>

        <h2 class="text-xl font-semibold mt-10 mb-4">Delivery Address</h2>
        <div class="space-y-4">
            @foreach ($addresses as $i => $address)
                <label class="card p-5 flex gap-4 cursor-pointer {{ !empty($address['selected']) ? 'ring-2 ring-[#2c4470]/30' : '' }}">
                    <div class="flex-1">
                        <div class="flex justify-between">
                            <p class="font-medium text-[#2c4470]">Delivery Address</p>
                            <input type="radio" name="address_index" value="{{ $i }}" {{ !empty($address['selected']) ? 'checked' : '' }} class="accent-[#2c4470]">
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
                <span class="flex items-center gap-3"><input type="radio" name="payment" value="UPI" checked class="accent-[#2c4470]"><span><b>UPI</b><br><span class="text-xs text-slate-500">Pay using GPay, PhonePe, Paytm etc.</span></span></span>
                <img src="{{ asset('images/payments/upi.png') }}" alt="UPI" class="h-8">
            </label>
            <label class="card p-4 flex items-center justify-between cursor-pointer">
                <span class="flex items-center gap-3"><input type="radio" name="payment" value="Credit / Debit Card" class="accent-[#2c4470]"><span><b>Credit / Debit Card</b><br><span class="text-xs text-slate-500">Visa, Mastercard, RuPay</span></span></span>
                <span class="text-xs font-bold tracking-widest text-slate-500">VISA</span>
            </label>
            <label class="card p-4 flex items-center justify-between cursor-pointer">
                <span class="flex items-center gap-3"><input type="radio" name="payment" value="Net Banking" class="accent-[#2c4470]"><span><b>Net Banking</b><br><span class="text-xs text-slate-500">All major banks supported</span></span></span>
                <span class="size-8 rounded-full bg-slate-100 grid place-items-center text-[#2c4470] text-xs font-bold">NB</span>
            </label>
        </div>
    </div>

    <aside class="card p-6">
        <h2 class="font-serif text-2xl text-center">Order Summary</h2>
        <div class="mt-6 space-y-4">
            @foreach (array_slice($items, 0, 4) as $item)
                <div class="flex gap-3">
                    <img src="{{ asset($item['image']) }}" class="size-16 rounded-lg object-cover" alt="">
                    <div class="text-sm">
                        <p class="font-medium">{{ $item['name'] }}</p>
                        <p class="text-xs text-slate-500">{{ $item['meta'] }}</p>
                        <p>₹ {{ number_format($item['unit_price']) }} · Qty : {{ $item['qty'] }}</p>
                        @if (!empty($item['artwork']))
                            <p class="text-xs text-emerald-600">Artwork attached</p>
                        @endif
                    </div>
                </div>
            @endforeach
            @if (count($items) > 4)
                <p class="text-xs text-slate-400">+ {{ count($items) - 4 }} more line(s)</p>
            @endif
        </div>
        <dl class="mt-6 space-y-3 text-sm">
            <div class="flex justify-between"><dt>Subtotal ( {{ $totals['units'] }} items )</dt><dd>₹ {{ number_format($totals['subtotal']) }}</dd></div>
            <div class="flex justify-between"><dt>Shipping</dt><dd>₹ {{ number_format($totals['shipping']) }}</dd></div>
            <div class="flex justify-between"><dt>Tax ( 18 % )</dt><dd>₹ {{ number_format($totals['tax']) }}</dd></div>
            <div class="flex justify-between font-semibold text-base pt-3 border-t border-dashed"><dt>Total Amount</dt><dd>₹ {{ number_format($totals['total']) }}</dd></div>
        </dl>
        <button class="btn btn-navy w-full h-12 mt-6">Place Order</button>
    </aside>
</form>
@endsection
