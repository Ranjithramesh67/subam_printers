@extends('layouts.app')
@section('title', 'Contact Us')

@section('content')
@include('partials.crumbs', ['crumbs' => [
    ['label' => 'Home', 'url' => route('home')],
    ['label' => 'Contact Us'],
]])

<section class="container-site text-center pt-6">
    <p class="text-[#30b054] tracking-[0.2em] text-sm font-semibold">GET IN TOUCH</p>
    <h1 class="font-serif text-4xl md:text-5xl mt-3">Let’s Bring Your Printing Ideas to Life</h1>
    <p class="mt-4 text-slate-500 max-w-2xl mx-auto">Have a printing requirement or need a custom quote? Contact our team for quality printing solutions tailored to your needs.</p>
</section>

<section class="container-site my-10 rounded-[32px] bg-[#f4f7fb] p-5 md:p-8 grid lg:grid-cols-2 gap-6">
    <div class="p-4">
        <p class="text-[#30b054] tracking-[0.18em] text-sm font-semibold">CONTACT US</p>
        <h2 class="font-serif text-4xl mt-2">Get in Touch</h2>
        <div class="mt-8 space-y-4">
            <div class="card p-4 flex gap-3 items-start">
                <span class="size-10 rounded-full bg-white border grid place-items-center text-[#2c4470]">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M8 14s5-4.2 5-8A5 5 0 003 6c0 3.8 5 8 5 8z"/><circle cx="8" cy="6" r="1.6"/></svg>
                </span>
                <div>
                    <p class="font-semibold">Subam Printers</p>
                    <p class="text-sm text-slate-500">Tiruvannamalai, Tamil Nadu, India</p>
                </div>
            </div>
            <div class="card p-4 flex gap-3 items-start">
                <span class="size-10 rounded-full bg-white border grid place-items-center text-[#2c4470]">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 4h3l1 3-2 1a9 9 0 004 4l1-2 3 1v3a1 1 0 01-1 1A11 11 0 013 5a1 1 0 011-1z"/></svg>
                </span>
                <div>
                    <p class="font-semibold">Phone & WhatsApp</p>
                    <p class="text-sm text-slate-500">+91 9876543210</p>
                </div>
            </div>
            <div class="card p-4 flex gap-3 items-start">
                <span class="size-10 rounded-full bg-white border grid place-items-center text-[#2c4470]">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="2" y="4" width="12" height="9" rx="1.5"/><path d="M3 5l5 4 5-4"/></svg>
                </span>
                <div>
                    <p class="font-semibold">Email</p>
                    <p class="text-sm text-slate-500">subamprinters@gmail.com</p>
                </div>
            </div>
        </div>
    </div>
    <form action="{{ route('contact.send') }}" method="post" class="card p-6 md:p-8">
        @csrf
        <h3 class="font-serif text-2xl text-center">Send us a Message</h3>
        @if(session('sent'))
            <p class="mt-4 text-sm text-emerald-600 text-center">Message sent. We will get back to you shortly.</p>
        @endif
        @if ($errors->any())
            <p class="mt-4 text-sm text-rose-500 text-center">{{ $errors->first() }}</p>
        @endif
        <label class="block mt-6 text-sm">Name</label>
        <input class="input mt-2" name="name" placeholder="Your Name" required>
        <label class="block mt-4 text-sm">Phone</label>
        <input class="input mt-2" name="phone" placeholder="Phone Number" required>
        <label class="block mt-4 text-sm">Email</label>
        <input class="input mt-2" type="email" name="email" placeholder="you@example.com" required>
        <label class="block mt-4 text-sm">Message</label>
        <textarea class="input mt-2 min-h-28" name="message" placeholder="Tell us what you would like to print" required></textarea>
        <button class="btn btn-green w-full h-12 mt-6">SEND MESSAGE</button>
    </form>
</section>
@endsection
