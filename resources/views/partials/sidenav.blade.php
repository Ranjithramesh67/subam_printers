@php $navUser = session('user'); @endphp
<div class="nav-overlay" data-nav-overlay></div>
<aside class="side-nav" data-side-nav>
    <div class="px-6 py-6 border-b border-slate-100">
        <img src="{{ asset('images/logo.png') }}" alt="Subam Printers" class="h-10">
    </div>
    <nav class="py-2">
        @foreach ([
            ['Home', route('home')],
            ['About Us', route('about')],
            ['Shop Now', route('shop')],
            ['Design Maker', route('design')],
            ['Contact Us', route('contact')],
        ] as [$label, $url])
            <a href="{{ $url }}" class="flex items-center justify-between px-6 py-4 border-b border-slate-100 text-slate-800 hover:bg-slate-50">
                <span>{{ $label }}</span>
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 3l6 5-6 5"/></svg>
            </a>
        @endforeach

        @if ($navUser)
            <a href="{{ route('account') }}" class="flex items-center justify-between px-6 py-4 border-b border-slate-100 text-slate-800 hover:bg-slate-50">
                <span>My Profile ({{ $navUser['name'] }})</span>
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 3l6 5-6 5"/></svg>
            </a>
            <a href="{{ route('orders') }}" class="flex items-center justify-between px-6 py-4 border-b border-slate-100 text-slate-800 hover:bg-slate-50">
                <span>My Orders</span>
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 3l6 5-6 5"/></svg>
            </a>
            <form action="{{ route('logout') }}" method="post">
                @csrf
                <button type="submit" class="w-full flex items-center justify-between px-6 py-4 border-b border-slate-100 text-rose-600 hover:bg-rose-50">
                    <span>Log Out</span>
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M7 3H3v12h4M11 8H5M9 5l3 3-3 3"/></svg>
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" class="flex items-center justify-between px-6 py-4 border-b border-slate-100 text-slate-800 hover:bg-slate-50">
                <span>Log In</span>
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 3l6 5-6 5"/></svg>
            </a>
            <a href="{{ route('register') }}" class="flex items-center justify-between px-6 py-4 border-b border-slate-100 text-slate-800 hover:bg-slate-50">
                <span>Sign Up</span>
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 3l6 5-6 5"/></svg>
            </a>
        @endif
    </nav>
</aside>
