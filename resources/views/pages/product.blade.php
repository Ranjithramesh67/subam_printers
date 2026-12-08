@extends('layouts.app')
@section('title', $product['title'])

@section('content')
@include('partials.crumbs', ['crumbs' => [
    ['label' => 'Home', 'url' => route('home')],
    ['label' => 'Shop', 'url' => route('shop')],
    ['label' => 'Product Details'],
]])

<div class="container-site pb-8">
    <div class="grid lg:grid-cols-2 gap-10 items-start mt-4">
        <div class="relative">
            <div class="card overflow-hidden relative">
                <img id="main-photo" src="{{ asset($product['gallery'][0]) }}" alt="{{ $product['title'] }}" class="w-full aspect-[4/3.2] object-cover">
                @if(count($product['gallery']) > 1)
                    <button type="button" class="absolute left-3 top-1/2 -translate-y-1/2 size-9 rounded-full bg-[#2c4470] text-white grid place-items-center cursor-pointer" onclick="cyclePhoto(-1)" aria-label="Previous image">&lt;</button>
                    <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 size-9 rounded-full bg-[#2c4470] text-white grid place-items-center cursor-pointer" onclick="cyclePhoto(1)" aria-label="Next image">&gt;</button>
                @endif
            </div>
            @if(count($product['gallery']) > 1)
                <div class="flex justify-center gap-2 mt-4">
                    @foreach ($product['gallery'] as $i => $img)
                        <button type="button" class="size-2.5 rounded-full {{ $i===0 ? 'bg-[#2c4470]' : 'bg-slate-300' }}" data-dot="{{ $i }}" onclick="showPhoto({{ $i }})"></button>
                    @endforeach
                </div>
            @endif
        </div>
        <div>
            <h1 class="font-serif text-4xl">{{ $product['title'] }}</h1>
            <p class="mt-4 text-slate-500 leading-7 max-w-xl">{{ $product['excerpt'] }}</p>
            <p class="mt-6 text-3xl font-semibold text-[#30b054]">₹ {{ number_format($product['price']) }} <span class="text-slate-400 line-through text-xl font-normal ml-2">₹ {{ number_format($product['price']) }}</span></p>
            <div class="mt-6 space-y-3 max-w-md">
                <button type="button" data-drawer-open="customize-drawer" class="btn btn-navy w-full h-12">Upload Your Design</button>
                <a href="{{ route('design', ['slug' => $product['slug']]) }}" class="btn btn-ai w-full h-12">Design With AI <span class="text-base">✦</span></a>
                <a href="{{ asset('templates/'.$product['slug'].'.pdf') }}" download class="btn btn-green w-full h-12">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M8 3v8M5 8l3 3 3-3M4 13h8"/></svg>
                    Download Template (PDF)
                </a>
                <form action="{{ route('wishlist.add') }}" method="post">
                    @csrf
                    <input type="hidden" name="slug" value="{{ $product['slug'] }}">
                    <button type="submit" class="btn btn-outline w-full h-12">{{ $inWishlist ? 'Saved to Wishlist' : 'Add to Wishlist' }}</button>
                </form>
            </div>
        </div>
    </div>

    <section class="mt-14 max-w-4xl">
        <h2 class="font-serif text-3xl">Product Details</h2>
        <p class="mt-4 text-slate-600 leading-7">{{ $product['details'] }}</p>
        <h2 class="font-serif text-3xl mt-10">Product Specifications</h2>
        <ul class="mt-4 space-y-2 text-slate-600">
            <li>Product Type : {{ $product['spec']['type'] }}</li>
            <li>Standard Size: {{ $product['spec']['size'] }}</li>
            <li>Paper / Material: {{ $product['spec']['paper'] }}</li>
            <li>GSM Options: {{ $product['spec']['gsm'] }}</li>
            <li>Printing: {{ $product['spec']['printing'] }}</li>
            <li>Lamination: {{ $product['spec']['lamination'] }}</li>
            <li>Special Finishes: {{ $product['spec']['finishes'] }}</li>
            <li>Design: {{ $product['spec']['design'] }}</li>
            <li>Artwork Formats: {{ $product['spec']['formats'] }}</li>
            <li>Specification Document: {{ $product['spec']['spec_doc'] }}</li>
        </ul>
    </section>

    <section class="mt-14">
        <h2 class="font-serif text-3xl mb-6">You May Also Like</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach (array_slice($related, 0, 4) as $item)
                @include('partials.product-card', ['product' => $item])
            @endforeach
        </div>
    </section>
</div>
@endsection

@push('modals')
<aside id="customize-drawer" class="drawer overflow-y-auto">
    <div class="p-6 border-b border-slate-100 flex items-center justify-between sticky top-0 bg-white">
        <h2 class="text-xl font-semibold">Customize The Print</h2>
        <button type="button" data-drawer-close class="size-9 rounded-full hover:bg-slate-100 cursor-pointer">×</button>
    </div>
    <form action="{{ route('product.cart', $product['slug']) }}" method="post" enctype="multipart/form-data" class="p-6 space-y-6">
        @csrf
        @if ($errors->any())
            <div class="rounded-xl bg-rose-50 text-rose-600 text-sm px-4 py-3">{{ $errors->first() }}</div>
        @endif
        <div>
            <p class="font-medium mb-3">Upload Your Design</p>
            <label for="artwork" class="block cursor-pointer rounded-2xl border-2 border-dashed border-slate-200 bg-[#f7f9fc] p-5 text-center hover:border-[#2c4470]/40 hover:bg-[#f0f4fb] transition">
                <svg class="mx-auto text-[#2c4470]" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><path d="M15 20V6M10 11l5-5 5 5"/><path d="M5 20v3h20v-3"/></svg>
                <span class="block mt-2 text-sm font-medium text-[#2c4470]">Click to upload artwork</span>
                <span class="block mt-1 text-xs text-slate-500">JPG, PNG, PDF, AI, PSD, EPS or ZIP · max 20 MB</span>
            </label>
            <input type="file" id="artwork" name="artwork" accept=".jpg,.jpeg,.png,.pdf,.ai,.psd,.eps,.svg,.zip" class="sr-only">
            <div id="artwork-preview" class="hidden mt-3 flex items-center gap-3 rounded-xl border border-slate-100 bg-white p-3">
                <img id="artwork-thumb" class="hidden size-12 rounded-lg object-cover" alt="Artwork preview">
                <div class="min-w-0">
                    <p id="artwork-name" class="text-sm font-medium truncate text-slate-700"></p>
                    <p id="artwork-note" class="text-xs text-emerald-600">Ready to upload</p>
                </div>
                <button type="button" id="artwork-clear" class="ml-auto text-xs text-rose-500 hover:underline cursor-pointer">Remove</button>
            </div>
        </div>
        <div>
            <p class="font-medium mb-3">Quantity</p>
            <div class="flex flex-wrap gap-2">
                @foreach ([100,200,300,400] as $q)
                    <label class="chip cursor-pointer"><input class="sr-only" type="radio" name="qty" value="{{ $q }}" @checked($q===100)> {{ $q }}</label>
                @endforeach
            </div>
        </div>
        <div>
            <p class="font-medium mb-3">Size</p>
            <div class="flex flex-wrap gap-2">
                <label class="chip is-active cursor-pointer"><input class="sr-only" type="radio" name="size" value="92 × 52 mm" checked> 92 × 52 mm</label>
                <label class="chip cursor-pointer"><input class="sr-only" type="radio" name="size" value="90 × 50 mm"> 90 × 50 mm</label>
            </div>
        </div>
        <div>
            <p class="font-medium mb-3">Paper / Material</p>
            <div class="flex flex-wrap gap-2">
                @foreach (['Art Board','Art Paper','Synthetic'] as $i => $p)
                    <label class="chip {{ $i===0 ? 'is-active' : '' }} cursor-pointer"><input class="sr-only" type="radio" name="paper" value="{{ $p }}" @checked($i===0)> {{ $p }}</label>
                @endforeach
            </div>
        </div>
        <div>
            <p class="font-medium mb-3">GSM (Thickness)</p>
            <div class="flex flex-wrap gap-2">
                @foreach (['300 GSM','350 GSM','400 GSM'] as $i => $g)
                    <label class="chip {{ $i===0 ? 'is-active' : '' }} cursor-pointer"><input class="sr-only" type="radio" name="gsm" value="{{ $g }}" @checked($i===0)> {{ $g }}</label>
                @endforeach
            </div>
        </div>
        <div>
            <p class="font-medium mb-3">Finishing</p>
            <div class="flex flex-wrap gap-2">
                @foreach (['Matte','Gloss','Knurling','Trip Off UV','Foil','Velvet','Embossed UV'] as $i => $f)
                    <label class="chip {{ $i===0 ? 'is-active' : '' }} cursor-pointer"><input class="sr-only" type="radio" name="finish" value="{{ $f }}" @checked($i===0)> {{ $f }}</label>
                @endforeach
            </div>
        </div>
        <div>
            <p class="font-medium mb-3">Printing Option</p>
            <div class="flex flex-wrap gap-2">
                <label class="chip is-active cursor-pointer"><input class="sr-only" type="radio" name="print" value="Single Side" checked> Single Side</label>
                <label class="chip cursor-pointer"><input class="sr-only" type="radio" name="print" value="Double Side"> Double Side</label>
            </div>
        </div>
        <div class="flex items-center justify-between pt-4 border-t border-slate-100">
            <p class="text-2xl font-semibold">₹ 2,000</p>
            <p class="text-sm text-slate-500">Qty : 100</p>
        </div>
        <button class="btn btn-navy w-full h-12">Add to Cart</button>
    </form>
</aside>
@endpush

@push('scripts')
<script>
    const photos = @json(array_map(fn ($img) => asset($img), $product['gallery']));
    let photoIndex = 0;
    function showPhoto(i) {
        photoIndex = (i + photos.length) % photos.length;
        const img = document.getElementById('main-photo');
        if (img) img.src = photos[photoIndex];
        document.querySelectorAll('[data-dot]').forEach((dot, n) => {
            dot.classList.toggle('bg-[#2c4470]', n === photoIndex);
            dot.classList.toggle('bg-slate-300', n !== photoIndex);
        });
    }
    function cyclePhoto(step) { showPhoto(photoIndex + step); }

    (function () {
        var input = document.getElementById('artwork');
        if (!input) return;
        var preview = document.getElementById('artwork-preview');
        var thumb = document.getElementById('artwork-thumb');
        var nameEl = document.getElementById('artwork-name');
        var note = document.getElementById('artwork-note');
        var clear = document.getElementById('artwork-clear');
        var maxBytes = 20 * 1024 * 1024;

        function reset() {
            input.value = '';
            preview.classList.add('hidden');
            thumb.classList.add('hidden');
            thumb.removeAttribute('src');
            nameEl.textContent = '';
        }

        input.addEventListener('change', function () {
            var file = input.files && input.files[0];
            if (!file) { reset(); return; }
            preview.classList.remove('hidden');
            nameEl.textContent = file.name + ' (' + (file.size / 1024 / 1024).toFixed(2) + ' MB)';
            if (file.size > maxBytes) {
                note.textContent = 'File too large — max 20 MB';
                note.className = 'text-xs text-rose-500';
            } else {
                note.textContent = 'Ready to upload';
                note.className = 'text-xs text-emerald-600';
            }
            if (file.type.indexOf('image/') === 0) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    thumb.src = e.target.result;
                    thumb.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            } else {
                thumb.classList.add('hidden');
            }
        });

        clear.addEventListener('click', reset);
    })();

</script>
@endpush
