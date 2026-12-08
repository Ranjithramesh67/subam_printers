<footer class="mt-16 bg-[#042048] text-white">
    <div class="container-site grid gap-10 py-14 md:grid-cols-4">
        <div>
            <span class="inline-flex items-center justify-center rounded-xl bg-white px-3 py-2 mb-6">
                <img src="{{ asset('images/logo.png') }}" alt="Subam Printers" class="h-10 w-auto">
            </span>
            <h3 class="font-semibold tracking-wide mb-3 text-[18px]">SUBAM PRINTERS</h3>
            <p class="text-sm text-[#9c9c9c] leading-7 max-w-xs">Quality printing solutions for businesses, institutions and individuals. From design to print, we help bring your ideas to life.</p>
            <p class="mt-7 text-[16px] font-semibold">Stay Updated</p>
            <form action="{{ route('subscribe') }}" method="post" class="mt-3 flex items-center overflow-hidden rounded-full border border-white/20 h-11 max-w-[280px]">
                @csrf
                <input name="email" type="email" required placeholder="Enter Email Address" class="flex-1 bg-transparent px-4 py-2 text-sm outline-none placeholder:text-[#9c9c9c]">
                <button class="m-1 size-9 rounded-[10px] bg-[#30b054] grid place-items-center cursor-pointer" aria-label="Subscribe">
                    <svg width="14" height="14" fill="none" stroke="white" stroke-width="2" stroke-linecap="round"><path d="M4 10l6-6M10 4H5M10 4v5"/></svg>
                </button>
            </form>
            @if(session('subscribed'))
                <p class="mt-2 text-sm text-[#30b054]">Thanks for subscribing.</p>
            @endif
        </div>
        <div>
            <h4 class="text-sm tracking-[0.16em] mb-5 font-semibold">SHOP</h4>
            <ul class="space-y-3 text-sm text-[#9c9c9c]">
                <li><a href="{{ route('shop') }}" class="hover:text-white">All Products</a></li>
                <li><a href="{{ route('shop', ['category' => 'visiting-cards']) }}" class="hover:text-white">Visiting Cards</a></li>
                <li><a href="{{ route('shop', ['category' => 'invitations']) }}" class="hover:text-white">Invitation Cards</a></li>
                <li><a href="{{ route('shop', ['category' => 'brochures']) }}" class="hover:text-white">Brochures</a></li>
                <li><a href="{{ route('shop', ['category' => 'packaging-boxes']) }}" class="hover:text-white">Packaging</a></li>
                <li><a href="{{ route('shop', ['category' => 'notices']) }}" class="hover:text-white">Flyers</a></li>
            </ul>
        </div>
        <div>
            <h4 class="text-sm tracking-[0.16em] mb-5 font-semibold">COMPANY</h4>
            <ul class="space-y-3 text-sm text-[#9c9c9c]">
                <li><a href="{{ route('about') }}" class="hover:text-white">About Us</a></li>
                <li><a href="{{ route('privacy') }}" class="hover:text-white">Privacy Policy</a></li>
                <li><a href="{{ route('terms') }}" class="hover:text-white">Terms & Condition</a></li>
                <li><a href="{{ route('refund') }}" class="hover:text-white">Refund Policy</a></li>
                <li><a href="{{ route('shipping') }}" class="hover:text-white">Shipping & Delivery</a></li>
            </ul>
        </div>
        <div>
            <h4 class="text-sm tracking-[0.16em] mb-5 font-semibold">SUPPORT</h4>
            <ul class="space-y-3 text-sm text-[#9c9c9c]">
                <li><a href="{{ route('orders') }}" class="hover:text-white">Track Order</a></li>
                <li><a href="{{ route('faq') }}" class="hover:text-white">Faq / Help</a></li>
                <li><a href="{{ route('returns') }}" class="hover:text-white">Return Policy</a></li>
                <li><a href="{{ route('contact') }}" class="hover:text-white">Contact Us</a></li>
            </ul>
            <p class="mt-10 text-sm tracking-[0.16em] font-semibold">FOLLOW US</p>
            <div class="mt-3 flex gap-3">
                <a href="#" class="size-9 rounded-[10px] bg-[#10284c] grid place-items-center text-white" aria-label="Facebook">
                    <svg width="14" height="14" fill="currentColor"><path d="M9 5H8V4c0-.4.2-.5.5-.5H9V2h-1.4C6.2 2 5.5 2.8 5.5 4.2V5H4v2h1.5v5H8V7h1.3L9 5z"/></svg>
                </a>
                <a href="#" class="size-9 rounded-[10px] bg-[#10284c] grid place-items-center text-white" aria-label="Instagram">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="2" y="2" width="10" height="10" rx="3"/><circle cx="7" cy="7" r="2.3"/><circle cx="10.2" cy="3.8" r=".7" fill="currentColor"/></svg>
                </a>
                <a href="#" class="size-9 rounded-[10px] bg-[#10284c] grid place-items-center text-white" aria-label="YouTube">
                    <svg width="14" height="14" fill="currentColor"><path d="M13 5.2s-.1-1.1-.5-1.6c-.5-.5-1-.5-1.3-.6C9.4 2.8 7 2.8 7 2.8h0s-2.4 0-4.2.2c-.3 0-.8.1-1.3.6C1.1 4.1 1 5.2 1 5.2S.9 6.5.9 7.8v.4c0 1.3.1 2.6.1 2.6s.1 1.1.5 1.6c.5.5 1.1.5 1.4.5 1 .1 4.1.2 4.1.2s2.4 0 4.2-.2c.3 0 .8-.1 1.3-.6.4-.5.5-1.6.5-1.6s.1-1.3.1-2.6v-.4c0-1.3-.1-2.6-.1-2.6zM5.8 9.6V5.6L9.4 7.6 5.8 9.6z"/></svg>
                </a>
            </div>
        </div>
    </div>
    <div class="bg-[#041838]">
        <div class="container-site flex flex-col md:flex-row gap-3 justify-between py-5 text-sm text-[#9c9c9c]">
            <p>© 2024 Subam Printers & Subam Digital Press. All rights reserved.</p>
            <p>
                <a href="{{ route('privacy') }}" class="hover:text-white">Privacy Policy</a>
                <span class="mx-3">|</span>
                <a href="{{ route('terms') }}" class="hover:text-white">Terms & Conditions</a>
            </p>
        </div>
    </div>
</footer>
