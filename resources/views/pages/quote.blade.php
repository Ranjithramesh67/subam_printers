@extends('layouts.app')
@section('title', 'Get a Quote')

@section('content')
@include('partials.crumbs', ['crumbs' => [
    ['label' => 'Home', 'url' => route('home')],
    ['label' => 'Get a Quote'],
]])

<section class="container-site grid lg:grid-cols-2 gap-10 py-10 items-start">
    <div>
        <p class="text-[#30b054] tracking-[0.2em] text-sm font-semibold">BULK PRINTING</p>
        <h1 class="font-serif text-4xl md:text-5xl mt-3">Printing for your business, quoted for your volume</h1>
        <p class="mt-4 text-slate-500">Tell us what you need, upload your files and our team will review and send a quote. Once approved, your quote becomes an order.</p>
        <ul class="mt-6 space-y-3 text-slate-600">
            <li>1. Share product, purpose and timeline.</li>
            <li>2. Add quantities, size, material and finish.</li>
            <li>3. Upload artwork and reference material.</li>
            <li>4. We reply, you approve, order placed.</li>
        </ul>
    </div>
    <form action="{{ route('contact.send') }}" method="post" class="card p-6 md:p-8">
        @csrf
        <h2 class="font-serif text-2xl">Request a quote</h2>
        <label class="block mt-5 text-sm">Name</label>
        <input class="input mt-2" name="name" required>
        <label class="block mt-4 text-sm">Email</label>
        <input class="input mt-2" type="email" name="email" required>
        <label class="block mt-4 text-sm">Phone</label>
        <input class="input mt-2" name="phone" required>
        <label class="block mt-4 text-sm">Product / Quantity</label>
        <input class="input mt-2" name="product" placeholder="Visiting cards, 5000 pcs">
        <label class="block mt-4 text-sm">Requirements</label>
        <textarea class="input mt-2 min-h-28" name="message" placeholder="Size, paper, finish, timeline"></textarea>
        <button class="btn btn-green w-full h-12 mt-6">Submit request</button>
    </form>
</section>
@endsection
