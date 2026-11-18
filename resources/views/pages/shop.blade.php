@extends('layouts.app')
@section('title', 'Shop')

@section('content')
@include('partials.crumbs', ['crumbs' => [
    ['label' => 'Home', 'url' => route('home')],
    ['label' => 'Shop'],
]])

<div class="container-site pb-16">
    <div class="flex flex-wrap gap-2 mt-6">
        <a href="{{ route('shop') }}" class="chip {{ empty($active) ? 'is-active' : '' }}">All Products</a>
        @foreach ($categories as $cat)
            <a href="{{ route('shop', ['category' => $cat['slug']]) }}" class="chip {{ ($active ?? '') === $cat['slug'] ? 'is-active' : '' }}">{{ $cat['shop'] ?? $cat['name'] }}</a>
        @endforeach
    </div>

    <div class="mt-8 rounded-[28px] bg-[#f4f7fb] px-5 py-4 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <p class="font-medium">All Products ( {{ $total }} )</p>
        <div class="flex items-center gap-3">
            <label class="text-sm text-slate-500">Sort By
                <select class="ml-2 rounded-full border border-slate-200 bg-white px-3 py-2 text-sm" onchange="location.href=this.value">
                    <option value="{{ route('shop', ['category' => $active, 'sort' => 'popular']) }}" @selected($sort==='popular')>Popular</option>
                    <option value="{{ route('shop', ['category' => $active, 'sort' => 'new']) }}" @selected($sort==='new')>New</option>
                    <option value="{{ route('shop', ['category' => $active, 'sort' => 'price']) }}" @selected($sort==='price')>Price</option>
                </select>
            </label>
            <button class="btn btn-navy h-10 px-4 text-sm" type="button">Filters</button>
        </div>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5 mt-8">
        @forelse ($products as $product)
            @include('partials.product-card', ['product' => $product])
        @empty
            <p class="col-span-full text-center text-slate-500 py-16">No products match this filter.</p>
        @endforelse
    </div>

    <div class="mt-10 flex items-center justify-center gap-2 text-sm text-slate-500">
        <span>Page 1 of 5</span>
        <span class="ml-3 size-8 rounded-full bg-slate-100 grid place-items-center">&lt;</span>
        @foreach (range(1,5) as $n)
            <span class="size-8 rounded-full grid place-items-center {{ $n===1 ? 'bg-[#2c4470] text-white' : 'bg-slate-100' }}">{{ $n }}</span>
        @endforeach
        <span class="size-8 rounded-full bg-slate-100 grid place-items-center">&gt;</span>
    </div>
</div>
@endsection
