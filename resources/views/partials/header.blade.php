@php
    $cartCount = \App\Support\Cart::count();
    $wishCount = \App\Support\Wishlist::count();
    $authUser = session('user');
@endphp
<header class="sticky top-0 z-30 bg-white">
    <div class="container-site flex flex-wrap items-center gap-3 py-3.5">
        <button type="button" class="size-10 rounded-lg grid place-items-center cursor-pointer text-[#2c4470] hover:bg-slate-50" data-open-nav aria-label="Open menu">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M4 6h12M4 10h12M4 14h12"/></svg>
        </button>

        <a href="{{ route('home') }}" class="shrink-0">
            <img src="{{ asset('images/logo.png') }}" alt="Subam Printers Tiruvannamalai" class="h-11 w-auto">
        </a>

        <form action="{{ route('search') }}" method="get" class="order-last w-full md:order-none md:flex-1 md:max-w-xl md:mx-4">
            <label class="sr-only" for="q">Search for products</label>
            <div class="flex w-full items-center overflow-hidden rounded-full border border-[#e6ebf2] bg-white h-11">
                <span class="pl-4 text-[#9aa3b2]">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="7" cy="7" r="5"/><path d="M11 11l3 3"/></svg>
                </span>
                <input id="q" name="q" value="{{ $query ?? '' }}" required minlength="1" class="flex-1 bg-transparent px-3 py-2 text-[12px] tracking-[0.08em] text-[#9aa3b2] outline-none uppercase placeholder:text-[#9aa3b2]" placeholder="SEARCH FOR PRODUCTS...">
                <button class="m-1 size-9 rounded-[10px] bg-[#2c4470] text-white grid place-items-center cursor-pointer" aria-label="Search">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 10l6-6M10 4H5M10 4v5"/></svg>
                </button>
            </div>
        </form>

        <div class="ml-auto flex items-center gap-1.5">
            <a href="{{ route('cart') }}" class="relative size-10 grid place-items-center rounded-full hover:bg-slate-50 text-[#6b7280]" aria-label="Cart ({{ $cartCount }})">
                <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M5 6h1.4l1 8.2h9.4L18 8.2H7"/><circle cx="9" cy="17.2" r="1.1"/><circle cx="15.6" cy="17.2" r="1.1"/></svg>
                @if ($cartCount > 0)
                    <span class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-[#30b054] text-white text-[10px] font-semibold grid place-items-center">{{ $cartCount }}</span>
                @endif
            </a>
            <a href="{{ route('wishlist') }}" class="relative size-10 grid place-items-center rounded-full hover:bg-slate-50 text-[#6b7280]" aria-label="Wishlist ({{ $wishCount }})">
                <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M11 17.2s-6.2-3.9-6.2-8.2A3.6 3.6 0 0111 6.2 3.6 3.6 0 0117.2 9c0 4.3-6.2 8.2-6.2 8.2z"/></svg>
                @if ($wishCount > 0)
                    <span class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-[#2c4470] text-white text-[10px] font-semibold grid place-items-center">{{ $wishCount }}</span>
                @endif
            </a>
            <a href="{{ route('account') }}" class="size-10 grid place-items-center rounded-full hover:bg-slate-50 text-[#6b7280] {{ request()->routeIs('account','orders','wishlist','password') ? 'bg-slate-100 text-[#2c4470]' : '' }}" aria-label="Account">
                <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="11" cy="8" r="3"/><path d="M5 17c1.4-3.2 10.6-3.2 12 0"/></svg>
            </a>
            @if ($authUser)
                <span class="hidden lg:inline text-sm text-slate-500 max-w-[120px] truncate">Hi, {{ $authUser['name'] }}</span>
                <form action="{{ route('logout') }}" method="post" class="hidden sm:block">
                    @csrf
                    <button type="submit" class="btn btn-outline h-10 px-4 text-sm">Log Out</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline h-10 px-4 text-sm">Log In</a>
                <a href="{{ route('register') }}" class="btn btn-navy h-10 px-4 text-sm hidden sm:inline-flex">Sign Up</a>
            @endif
            <a href="{{ route('quote') }}" class="btn btn-green btn-pill h-11 px-5 text-[13px] tracking-[0.04em] ml-1 hidden xl:inline-flex">GET A QUOTE</a>
        </div>
    </div>
</header>
