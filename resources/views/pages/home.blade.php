@extends('layouts.app')
@section('title', 'Premium printing, configured exactly your way')

@section('content')
<section class="bg-[#30b054] text-white">
    <div class="container-site flex flex-wrap items-center justify-center gap-x-10 gap-y-2 py-2 text-[12px] md:text-[13px] font-semibold tracking-wide">
        <span class="flex items-center gap-2"><img src="{{ asset('images/trust-truck.png') }}" alt="" class="h-8 w-auto"> QUICK & FAST DELIVERY</span>
        <span class="flex items-center gap-2"><img src="{{ asset('images/trust-shield.png') }}" alt="" class="h-8 w-auto"> TRUSTED BY 5000+ CUSTOMERS</span>
        <span class="flex items-center gap-2"><img src="{{ asset('images/trust-badge.png') }}" alt="" class="h-8 w-auto"> 100% CUSTOMIZED PRINTING</span>
    </div>
</section>

<section class="relative min-h-[560px] md:min-h-[640px] overflow-hidden">
    <img src="{{ asset('images/hero.jpg') }}" alt="Premium printed stationery" class="absolute inset-0 w-full h-full object-cover">
    <div class="absolute inset-0 bg-gradient-to-b from-black/25 via-black/20 to-black/35"></div>
    <div class="relative container-site min-h-[560px] md:min-h-[640px] flex flex-col items-center justify-center text-center text-white px-4">
        <p class="tracking-[0.28em] text-xs md:text-sm">ONLINE PRINT STORE · TIRUVANNAMALAI</p>
        <h1 class="font-serif text-4xl md:text-6xl leading-tight max-w-3xl mt-4">Premium printing, configured exactly your way.</h1>
        <p class="mt-5 max-w-2xl text-sm md:text-base text-white/90">Pick the size, paper, finish and quantity, watch your price update live, then upload your artwork. We proof it, print it and deliver it.</p>
        <a href="{{ route('shop') }}" class="btn btn-green mt-8 h-12 px-8">SHOP PRINTING</a>
    </div>
</section>

<section class="py-16 md:py-20">
    <div class="container-site">
        <p class="text-[#30b054] tracking-[0.2em] text-sm font-semibold">SHOP BY CATEGORY</p>
        <h2 class="font-serif text-3xl md:text-5xl mt-2">Everything you need printed</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-5 mt-10">
            @foreach ($categories as $cat)
                <a href="{{ route('shop', ['category' => $cat['slug']]) }}" class="cat-card text-center">
                    <div class="rounded-[28px] overflow-hidden aspect-[4/3.3] shadow-sm">
                        <img src="{{ asset($cat['image']) }}" alt="{{ $cat['name'] }}" class="w-full h-full object-cover">
                    </div>
                    <span class="mt-3 inline-flex min-w-[70%] justify-center rounded-full border border-slate-200 px-4 py-2 text-sm text-[#2c4470] bg-white">{{ $cat['name'] }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="py-8 bg-[#f7f9fc]" data-tabs>
    <div class="container-site py-10">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <p class="text-[#30b054] tracking-[0.2em] text-sm font-semibold">FEATURED PRODUCTS</p>
                <h2 class="font-serif text-3xl md:text-5xl mt-2">Customer Favourites</h2>
            </div>
            <div class="flex rounded-full bg-white p-1 border border-slate-200 w-fit">
                <button class="chip border-0 is-active" data-tab="all">All</button>
                <button class="chip border-0" data-tab="Bestseller">Bestseller</button>
                <button class="chip border-0" data-tab="New arrivals">New arrivals</button>
            </div>
        </div>
        <div class="grid md:grid-cols-3 gap-6 mt-10">
            @foreach (array_slice($products, 0, 3) as $product)
                <div data-tab-panel="{{ $product['badge'] ?? 'all' }}">
                    @include('partials.product-card', ['product' => $product])
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-16">
    <div class="container-site text-center">
        <p class="text-[#30b054] tracking-[0.2em] text-sm font-semibold">WHY CHOOSE US</p>
        <h2 class="font-serif text-3xl md:text-5xl mt-2">Print You Can Plan Around</h2>
        <div class="grid md:grid-cols-3 gap-6 mt-12 text-left">
            @foreach ($reasons as $reason)
                <article class="card p-7">
                    <div class="size-12 rounded-2xl bg-[#30b054] grid place-items-center mb-4 p-2">
                        <img src="{{ asset($reason['icon']) }}" alt="" class="size-full object-contain">
                    </div>
                    <h3 class="text-lg font-semibold">{{ $reason['title'] }}</h3>
                    <p class="mt-2 text-sm text-slate-500 leading-6">{{ $reason['text'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="py-8 bg-[#f7f9fc]">
    <div class="container-site py-10 text-center">
        <p class="text-[#30b054] tracking-[0.2em] text-sm font-semibold">PRINTING MACHINERY</p>
        <h2 class="font-serif text-3xl md:text-5xl mt-2">The Presses Behind Every Order</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5 mt-12 text-left">
            @foreach ($machines as $machine)
                <article class="machine-card card overflow-hidden">
                    <div class="aspect-[4/3] overflow-hidden">
                        <img src="{{ asset($machine['image']) }}" alt="{{ $machine['name'] }}" class="w-full h-full object-cover">
                    </div>
                    <div class="p-4">
                        <p class="text-[11px] tracking-[0.16em] uppercase text-slate-400">{{ $machine['tag'] }}</p>
                        <h3 class="font-semibold mt-1">{{ $machine['name'] }}</h3>
                        <p class="text-sm text-slate-500 mt-2 leading-6">{{ $machine['text'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="py-4">
    <div class="bg-[#30b054] text-white overflow-hidden">
        <div class="trust-marquee py-3 text-sm font-semibold tracking-[0.2em]">
            <span>NEW ARRIVALS · VISITING CARDS · BROCHURES · INVITATIONS · BOOK WORKS · PACKAGING & BOXES · NEW ARRIVALS · VISITING CARDS · BROCHURES · INVITATIONS · BOOK WORKS · PACKAGING & BOXES · </span>
        </div>
    </div>
</section>

<section class="py-16">
    <div class="container-site grid lg:grid-cols-2 gap-10 items-center">
        <div>
            <p class="text-[#30b054] tracking-[0.2em] text-sm font-semibold">BULK PRINTING & BUSINESS ORDERS</p>
            <h2 class="font-serif text-4xl md:text-5xl mt-3 leading-tight">Printing for your business, quoted for your volume</h2>
            <p class="mt-4 text-slate-500 max-w-xl">Tell us what you need, upload your files and our team will review and send a quote. Once approved, your quote becomes an order.</p>
            <div class="flex flex-wrap gap-2 mt-6">
                @foreach (['Corporate stationery','Marketing material','Packaging','Event material'] as $tag)
                    <span class="chip">{{ $tag }}</span>
                @endforeach
            </div>
            <a href="{{ route('quote') }}" class="btn btn-navy mt-8 h-11 px-6">Know More</a>
        </div>
        <div class="space-y-3">
            @foreach ([
                ['Share your requirements', 'Product, purpose and timeline.'],
                ['Add quantities and specifications', 'Size, material, finish and volume.'],
                ['Upload your files', 'Artwork and reference material.'],
                ['Review and approve the quote', 'We reply, you approve, order placed.'],
            ] as $i => $step)
                <div class="card p-5 flex gap-4 items-start">
                    <span class="size-8 rounded-full bg-[#2c4470] text-white grid place-items-center text-sm">{{ $i+1 }}</span>
                    <div>
                        <h3 class="font-semibold">{{ $step[0] }}</h3>
                        <p class="text-sm text-slate-500">{{ $step[1] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="relative py-20 overflow-hidden">
    <img src="{{ asset('images/machines/floor.jpg') }}" class="absolute inset-0 w-full h-full object-cover" alt="">
    <div class="absolute inset-0 bg-[#042048]/75"></div>
    <div class="relative container-site text-white">
        <p class="tracking-[0.2em] text-sm">PRINTING SERVICES</p>
        <h2 class="font-serif text-4xl md:text-5xl mt-3">From a Single Card to a Full Print Run</h2>
        <p class="mt-4 max-w-xl text-white/80">Pick the size, paper, finish and quantity, watch your price update live, then upload your artwork. We proof it, print it and deliver it.</p>
        <div class="grid md:grid-cols-2 gap-4 mt-10 max-w-3xl">
            @foreach ([
                ['Digital printing', 'Short runs and quick turnarounds with consistent colour.', 'images/services/digital.png'],
                ['Packaging & finishing', 'Boxes, labels, lamination, UV and foil to complete the job.', 'images/services/packaging.png'],
                ['Large-run printing', 'Cost-effective volumes for business and trade orders.', 'images/services/large-run.png'],
                ['Design support', 'Use our working files, or create with Canva, ChatGPT or Gemini & upload.', 'images/services/design.png'],
            ] as $svc)
                <div class="rounded-2xl bg-white/10 backdrop-blur p-5 border border-white/15">
                    <img src="{{ asset($svc[2]) }}" alt="" class="size-10 mb-3 object-contain">
                    <h3 class="font-semibold">{{ $svc[0] }}</h3>
                    <p class="text-sm text-white/75 mt-1">{{ $svc[1] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-16">
    <div class="container-site grid lg:grid-cols-[1.1fr_.9fr] gap-10 items-center">
        <div class="relative">
            <img src="{{ asset('images/about/factory-ext.jpg') }}" alt="Subam Printers factory" class="rounded-[28px] w-full h-[360px] object-cover">
            <div class="absolute left-6 -bottom-6 bg-white card px-6 py-4">
                <p class="text-3xl font-serif">25+</p>
                <p class="text-sm text-slate-500">Printing Machines</p>
            </div>
        </div>
        <div>
            <p class="text-[#30b054] tracking-[0.2em] text-sm font-semibold">ABOUT SUBAM PRINTERS</p>
            <h2 class="font-serif text-4xl md:text-5xl mt-3 leading-tight">Printing from Tiruvannamalai, now online</h2>
            <p class="mt-4 text-slate-500">Subam Printers Press bring their printing work to an online store, where you can configure a product, upload your artwork and follow the order through to delivery.</p>
            <a href="{{ route('about') }}" class="btn btn-navy mt-8 h-11 px-6">Know More</a>
        </div>
    </div>
</section>

<section class="relative py-20">
    <img src="{{ asset('images/machines/office.jpg') }}" class="absolute inset-0 w-full h-full object-cover" alt="">
    <div class="absolute inset-0 bg-[#042048]/70"></div>
    <div class="relative container-site text-white text-center">
        <p class="tracking-[0.2em] text-sm">WHAT CUSTOMERS SAY</p>
        <h2 class="font-serif text-4xl mt-2">Customer testimonials</h2>
        <div class="grid md:grid-cols-3 gap-5 mt-10 text-left">
            @foreach ($testimonials as $t)
                <article class="rounded-3xl bg-white text-slate-800 p-6">
                    <div class="text-4xl text-[#2c4470] leading-none">“</div>
                    <p class="text-sm leading-6 mt-2">{{ $t['quote'] }}</p>
                    <p class="mt-5 font-semibold">{{ $t['name'] }}</p>
                    <p class="text-xs text-slate-500">{{ $t['city'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="py-16">
    <div class="container-site max-w-3xl">
        <p class="text-center text-[#30b054] tracking-[0.2em] text-sm font-semibold">FAQ</p>
        <h2 class="font-serif text-4xl text-center mt-2">Frequently Asked Questions</h2>
        <p class="text-center text-slate-500 mt-2">Quick answers to common questions about our printing services.</p>
        <div class="mt-10 space-y-3">
            @foreach ($faqs['General Questions'] as $i => $faq)
                <article class="faq-item card" data-faq>
                    <button class="w-full flex items-center justify-between px-5 py-4 text-left cursor-pointer">
                        <span class="font-medium">{{ $i+1 }}. {{ $faq['q'] }}</span>
                        <span class="text-xl leading-none">+</span>
                    </button>
                    <div data-faq-panel hidden class="px-5 pb-4 text-sm text-slate-500">{{ $faq['a'] }}</div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="bg-[#042048] text-white py-16">
    <div class="container-site text-center">
        <p class="tracking-[0.2em] text-sm text-emerald-300">PREMIUM FINISHING</p>
        <h2 class="font-serif text-4xl mt-2">The Finish that Makes it Feel Premium</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4 mt-10">
            @foreach ($finishes as $finish)
                <figure>
                    <div class="rounded-3xl overflow-hidden aspect-square">
                        <img src="{{ asset($finish['image']) }}" alt="{{ $finish['name'] }}" class="w-full h-full object-cover">
                    </div>
                    <figcaption class="mt-3 text-sm">{{ $finish['name'] }}</figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>

<section class="relative min-h-[340px] flex items-center">
    <img src="{{ asset('images/cta-factory.jpg') }}" class="absolute inset-0 w-full h-full object-cover" alt="Subam Printers factory">
    <div class="absolute inset-0 bg-black/45"></div>
    <div class="relative container-site text-white py-16">
        <h2 class="font-serif text-4xl md:text-5xl max-w-xl">Planning a Large Print Run? Get a quote.</h2>
        <p class="mt-4 max-w-lg text-white/85">Share your requirements, quantities and files. We review every request and reply with a quote.</p>
        <a href="{{ route('quote') }}" class="btn btn-green mt-8 h-12 px-7">Request a quote</a>
    </div>
</section>
@endsection
