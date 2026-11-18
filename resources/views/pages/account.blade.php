@extends('layouts.app')
@section('title', 'My Account')

@section('content')
@include('partials.crumbs', ['crumbs' => [
    ['label' => 'Home', 'url' => route('home')],
    ['label' => 'My Account'],
]])

<div class="container-site pb-16 grid lg:grid-cols-[260px_1fr] gap-6 items-start mt-4">
    @include('partials.account-nav')
    <div>
        <h2 class="text-xl font-semibold">My Info</h2>
        <p class="text-sm text-slate-500">Manage Your Personal Details, Contact Information</p>

        <div class="mt-5 rounded-2xl bg-[#eef3fb] px-5 py-4 flex items-center justify-between">
            <div>
                <p class="text-xs text-slate-500">Your Dashboard</p>
                <p class="font-serif text-2xl text-[#2c4470]">Welcome Arun Kumar</p>
            </div>
            <a href="{{ route('home') }}" class="btn h-10 px-4 bg-[#ef4444] text-white">Log Out</a>
        </div>

        <div class="grid md:grid-cols-2 gap-5 mt-5">
            <article class="card p-5">
                <div class="flex justify-between items-center">
                    <h3 class="font-semibold text-[#2c4470]">My Information</h3>
                    <button class="text-slate-400" aria-label="Edit">✎</button>
                </div>
                <dl class="mt-4 space-y-3 text-sm">
                    <div><dt class="text-slate-400 text-xs">Full Name</dt><dd>Arun Kumar</dd></div>
                    <div><dt class="text-slate-400 text-xs">Email Address</dt><dd>arunkumar@gmail.com</dd></div>
                    <div><dt class="text-slate-400 text-xs">Mobile Number</dt><dd>+91 9876543210</dd></div>
                </dl>
            </article>
            @foreach ($addresses as $address)
                <article class="card p-5">
                    <div class="flex justify-between items-center">
                        <h3 class="font-semibold text-[#2c4470]">Delivery Address</h3>
                        <span class="text-slate-400 text-sm">Edit</span>
                    </div>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div><dt class="text-slate-400 text-xs">Full Name</dt><dd>{{ $address['name'] }}</dd></div>
                        <div><dt class="text-slate-400 text-xs">Mobile Number</dt><dd>{{ $address['mobile'] }}</dd></div>
                        <div><dt class="text-slate-400 text-xs">Address</dt><dd>{{ $address['address'] }}</dd></div>
                    </dl>
                </article>
            @endforeach
        </div>
    </div>
</div>
@endsection
