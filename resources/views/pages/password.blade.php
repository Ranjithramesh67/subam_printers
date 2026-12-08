@extends('layouts.app')
@section('title', 'Change Password')

@section('content')
@include('partials.crumbs', ['crumbs' => [
    ['label' => 'Home', 'url' => route('home')],
    ['label' => 'My Account'],
]])

<div class="container-site pb-16 grid lg:grid-cols-[260px_1fr] gap-6 items-start mt-4">
    @include('partials.account-nav')
    <div>
        <h2 class="text-xl font-semibold">Change Password</h2>
        <p class="text-sm text-slate-500">For Your Security , We’ll Send a Password reset link</p>
        @if (session('password_link_sent'))
            <div class="mt-5 rounded-2xl bg-emerald-50 text-emerald-700 text-sm px-4 py-3">{{ session('password_link_sent') }}</div>
        @endif
        <form action="{{ route('password.send') }}" method="post" class="card p-6 mt-5 max-w-xl">
            @csrf
            <label class="text-sm" for="email">Enter Email Address</label>
            <input id="email" name="email" class="input mt-2" type="email" value="{{ old('email') }}" placeholder="Enter Email Address" required>
            @error('email')
                <p class="mt-2 text-sm text-rose-500">{{ $message }}</p>
            @enderror
            <button class="btn btn-navy h-11 px-6 mt-5">Send Link</button>
        </form>
    </div>
</div>
@endsection
