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
        <form class="card p-6 mt-5 max-w-xl">
            <label class="text-sm">Enter Email Address</label>
            <input class="input mt-2" type="email" placeholder="Enter Email Address" required>
            <button class="btn btn-navy h-11 px-6 mt-5">Send Link</button>
        </form>
    </div>
</div>
@endsection
