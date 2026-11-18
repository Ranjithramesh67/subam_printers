<aside class="card p-3 h-fit">
    @php
        $links = [
            ['profile', 'My Profile', route('account'), 'user'],
            ['orders', 'My Orders', route('orders'), 'bag'],
            ['wishlist', 'My Wishlist', route('wishlist'), 'heart'],
            ['password', 'Password', route('password'), 'lock'],
        ];
    @endphp
    @foreach ($links as [$key, $label, $url, $icon])
        <a href="{{ $url }}" class="flex items-center gap-3 rounded-2xl px-4 py-3 mb-1 {{ ($tab ?? '') === $key ? 'bg-[#2c4470] text-white' : 'text-slate-600 hover:bg-slate-50' }}">
            @if($icon === 'user')
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="9" cy="6" r="3"/><path d="M3 15c1.2-3 10.8-3 12 0"/></svg>
            @elseif($icon === 'bag')
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 6h10l-1 9H5L4 6z"/><path d="M7 6V5a2 2 0 014 0v1"/></svg>
            @elseif($icon === 'heart')
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M9 15s-5-3.2-5-7a3 3 0 015-2 3 3 0 015 2c0 3.8-5 7-5 7z"/></svg>
            @else
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="4" y="8" width="10" height="8" rx="2"/><path d="M6 8V6a3 3 0 016 0v2"/></svg>
            @endif
            <span class="font-medium">{{ $label }}</span>
        </a>
    @endforeach
</aside>
