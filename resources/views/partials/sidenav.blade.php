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
            ['Contact Us', route('contact')],
            ['My Profile', route('account')],
        ] as [$label, $url])
            <a href="{{ $url }}" class="flex items-center justify-between px-6 py-4 border-b border-slate-100 text-slate-800 hover:bg-slate-50">
                <span>{{ $label }}</span>
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 3l6 5-6 5"/></svg>
            </a>
        @endforeach
    </nav>
</aside>
