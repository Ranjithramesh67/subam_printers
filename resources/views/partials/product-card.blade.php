<a href="{{ route('product', $product['slug']) }}" class="product-card card overflow-hidden block group">
    <div class="aspect-[4/3.2] overflow-hidden bg-[#f6f7f9]">
        <img src="{{ asset($product['image']) }}" alt="{{ $product['name'] }}" class="w-full h-full object-cover">
    </div>
    <div class="p-4">
        <p class="text-[11px] tracking-[0.16em] uppercase text-[#30b054] font-semibold">{{ $product['category_label'] }}</p>
        <h3 class="mt-1 font-semibold text-[#111] font-sans">{{ $product['name'] }}</h3>
        <p class="text-xs text-[#8b93a1] mt-1">{{ $product['options'] }}</p>
        <p class="mt-2 text-sm text-[#111]">From <span class="font-semibold">₹ {{ number_format($product['price']) }}</span></p>
    </div>
</a>
