<div class="container-site pt-10 pb-2 text-[30px] md:text-[34px] font-serif text-[#111]">
    @foreach ($crumbs as $i => $crumb)
        @if ($i > 0)
            <span class="text-[#d5d5d5] mx-2 font-serif">/</span>
        @endif
        @if (!empty($crumb['url']) && $i < count($crumbs) - 1)
            <a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a>
        @else
            <span>{{ $crumb['label'] }}</span>
        @endif
    @endforeach
</div>
