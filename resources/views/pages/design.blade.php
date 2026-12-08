@extends('layouts.app')
@section('title', 'Design Maker')

@section('content')
@include('partials.crumbs', ['crumbs' => [
    ['label' => 'Home', 'url' => route('home')],
    ['label' => 'Design Maker'],
]])

@php
    $selected = collect($products)->firstWhere('slug', $active) ?? ($products[0] ?? null);
@endphp

<section class="container-site pb-16">
    <div class="max-w-2xl">
        <p class="text-[#30b054] tracking-[0.2em] text-sm font-semibold">DESIGN MAKER STUDIO</p>
        <h1 class="font-serif text-4xl md:text-5xl mt-3">Build your print, live</h1>
        <p class="mt-4 text-slate-500">Pick a product, add your details and colours, drag elements around the canvas and generate concepts with AI. When it looks right, add it to your cart or export a PNG.</p>
    </div>

    <div class="grid xl:grid-cols-[1.15fr_.85fr] gap-8 items-start mt-10">
        <div class="space-y-4">
            <div class="card p-3 md:p-5 bg-[#f7f9fc]">
                <canvas id="design-canvas" width="1400" height="900" tabindex="0" aria-label="Live preview of your print design" class="w-full h-auto rounded-2xl shadow-sm cursor-default touch-none"></canvas>
                <p class="mt-3 text-center text-xs text-slate-400">Tip: click an element on the canvas and drag to reposition it. Use the arrow keys to nudge.</p>
            </div>

            <div class="card p-3 flex flex-wrap items-center gap-2">
                <button type="button" id="undo" class="btn btn-outline h-9 px-3 text-xs" title="Undo">Undo</button>
                <button type="button" id="redo" class="btn btn-outline h-9 px-3 text-xs" title="Redo">Redo</button>
                <span class="mx-1 h-6 w-px bg-slate-200"></span>
                <span class="text-xs text-slate-400">Align</span>
                <button type="button" data-align="left" class="align-btn size-9 rounded-lg border border-slate-200 grid place-items-center hover:bg-slate-50" aria-label="Align left">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M3 4h10M3 8h7M3 12h10"/></svg>
                </button>
                <button type="button" data-align="center" class="align-btn size-9 rounded-lg border border-slate-200 grid place-items-center hover:bg-slate-50" aria-label="Align center">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M3 4h10M5 8h6M3 12h10"/></svg>
                </button>
                <button type="button" data-align="right" class="align-btn size-9 rounded-lg border border-slate-200 grid place-items-center hover:bg-slate-50" aria-label="Align right">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M3 4h10M6 8h7M3 12h10"/></svg>
                </button>
                <span class="ml-auto flex gap-2">
                    <button type="button" id="ai-generate" class="btn btn-navy h-9 px-3 text-xs inline-flex items-center gap-1">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M7 1l1.5 4L13 6.5 8.5 8 7 12 5.5 8 1 6.5 5.5 5 7 1z"/></svg>
                        Generate with AI
                    </button>
                    <button type="button" id="reset-design" class="btn btn-outline h-9 px-3 text-xs">Reset</button>
                </span>
            </div>

            <div class="card p-5 flex items-center justify-between gap-4">
                <div class="min-w-0">
                    <p id="preview-product" class="font-serif text-xl truncate">{{ $selected['title'] ?? $selected['name'] ?? 'Print product' }}</p>
                    <p id="preview-spec" class="text-xs text-slate-500 mt-1">
                        @if ($selected)
                            {{ $selected['spec']['size'] ?? '' }} &middot; {{ $selected['spec']['paper'] ?? '' }} &middot; {{ $selected['spec']['gsm'] ?? '' }} GSM
                        @endif
                    </p>
                </div>
                <div class="text-right whitespace-nowrap">
                    <p id="preview-total" class="text-xl font-semibold text-[#30b054]">&#8377; 2,000</p>
                    <p id="preview-unit" class="text-[11px] text-slate-400">for 100 pcs</p>
                </div>
            </div>
        </div>

        <form action="{{ route('design.cart') }}" method="post" enctype="multipart/form-data" id="design-form" class="card p-6 md:p-7">
            @csrf
            <input type="hidden" name="design_data" id="design_data">

            <div class="grid grid-cols-2 gap-3">
                <div class="col-span-2">
                    <label for="slug" class="block text-sm font-medium">Product</label>
                    <select name="slug" id="slug" class="input mt-2">
                        @foreach ($products as $product)
                            <option value="{{ $product['slug'] }}"
                                @selected($product['slug'] === $active)
                                data-price="{{ $product['price'] }}"
                                data-title="{{ $product['title'] ?? $product['name'] }}"
                                data-spec="{{ ($product['spec']['size'] ?? '') . ' · ' . ($product['spec']['paper'] ?? '') . ' · ' . ($product['spec']['gsm'] ?? '') . ' GSM' }}">
                                {{ $product['name'] }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="qty" class="block text-sm font-medium">Quantity</label>
                    <select name="qty" id="qty" class="input mt-2">
                        @foreach ([100, 200, 500, 1000, 2000] as $q)
                            <option value="{{ $q }}" @selected($q === 100)>{{ $q }} pcs</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="bg_style" class="block text-sm font-medium">Background</label>
                    <select id="bg_style" class="input mt-2">
                        <option value="solid">Solid</option>
                        <option value="gradient">Gradient</option>
                        <option value="grid">Grid</option>
                        <option value="dots">Dots</option>
                    </select>
                </div>
            </div>

            <div class="mt-5 grid grid-cols-3 gap-2 rounded-xl bg-slate-100 p-1 text-sm" role="tablist">
                <button type="button" data-tab="templates" class="tab-btn rounded-lg py-2 font-medium">Templates</button>
                <button type="button" data-tab="content" class="tab-btn rounded-lg py-2 font-medium">Content</button>
                <button type="button" data-tab="style" class="tab-btn rounded-lg py-2 font-medium">Style</button>
            </div>

            <div data-panel="templates" class="panel mt-4">
                <div id="template-grid" class="grid grid-cols-2 gap-3"></div>
                <p class="mt-3 text-xs text-slate-400">Choose a starting point. You can fine-tune colours, fonts and text in the other tabs.</p>
            </div>

            <div data-panel="content" class="panel mt-4 space-y-4 hidden">
                <div>
                    <label for="headline" class="block text-sm font-medium">Headline</label>
                    <input type="text" name="headline" id="headline" value="Your Name" maxlength="40" class="input mt-2">
                </div>
                <div>
                    <label for="subline" class="block text-sm font-medium">Subline</label>
                    <input type="text" name="subline" id="subline" value="Founder &amp; Director" maxlength="80" class="input mt-2">
                </div>
                <div>
                    <label for="contact" class="block text-sm font-medium">Contact</label>
                    <input type="text" name="contact" id="contact" value="+91 98765 43210" maxlength="80" class="input mt-2">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="headline_font" class="block text-sm font-medium">Headline font</label>
                        <select id="headline_font" class="input mt-2">
                            <option value="Georgia, serif">Georgia</option>
                            <option value="'Times New Roman', serif">Times New Roman</option>
                            <option value="Arial, sans-serif">Arial</option>
                            <option value="Verdana, sans-serif">Verdana</option>
                            <option value="'Trebuchet MS', sans-serif">Trebuchet</option>
                            <option value="'Courier New', monospace">Courier</option>
                        </select>
                    </div>
                    <div>
                        <label for="body_font" class="block text-sm font-medium">Body font</label>
                        <select id="body_font" class="input mt-2">
                            <option value="Arial, sans-serif">Arial</option>
                            <option value="Verdana, sans-serif">Verdana</option>
                            <option value="Georgia, serif">Georgia</option>
                            <option value="'Trebuchet MS', sans-serif">Trebuchet</option>
                            <option value="'Courier New', monospace">Courier</option>
                        </select>
                    </div>
                </div>
                <div class="space-y-3">
                    <label class="block text-xs font-medium text-slate-500">Headline size <span id="headline_size_val" class="text-slate-400"></span></label>
                    <input type="range" id="headline_size" min="48" max="170" step="2" value="104" class="w-full accent-[#2c4470]">
                    <label class="block text-xs font-medium text-slate-500">Subline size <span id="subline_size_val" class="text-slate-400"></span></label>
                    <input type="range" id="subline_size" min="24" max="90" step="2" value="46" class="w-full accent-[#2c4470]">
                    <label class="block text-xs font-medium text-slate-500">Contact size <span id="contact_size_val" class="text-slate-400"></span></label>
                    <input type="range" id="contact_size" min="18" max="60" step="2" value="34" class="w-full accent-[#2c4470]">
                </div>
                <div class="flex flex-wrap gap-3 text-sm">
                    <label class="inline-flex items-center gap-2"><input type="checkbox" id="show_label" checked class="accent-[#2c4470]"> Product label</label>
                    <label class="inline-flex items-center gap-2"><input type="checkbox" id="show_accent" checked class="accent-[#2c4470]"> Accent bar</label>
                    <label class="inline-flex items-center gap-2"><input type="checkbox" id="show_border" checked class="accent-[#2c4470]"> Border</label>
                </div>
            </div>

            <div data-panel="style" class="panel mt-4 space-y-4 hidden">
                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label for="bg_color" class="block text-sm font-medium">Background</label>
                        <input type="color" name="bg_color" id="bg_color" value="#ffffff" class="mt-2 h-11 w-full cursor-pointer rounded-xl border border-slate-200 bg-white p-1">
                    </div>
                    <div>
                        <label for="text_color" class="block text-sm font-medium">Text</label>
                        <input type="color" name="text_color" id="text_color" value="#2c4470" class="mt-2 h-11 w-full cursor-pointer rounded-xl border border-slate-200 bg-white p-1">
                    </div>
                    <div>
                        <label for="accent_color" class="block text-sm font-medium">Accent</label>
                        <input type="color" name="accent_color" id="accent_color" value="#30b054" class="mt-2 h-11 w-full cursor-pointer rounded-xl border border-slate-200 bg-white p-1">
                    </div>
                </div>
                <div>
                    <p class="text-sm font-medium mb-2">Quick palettes</p>
                    <div id="palette-row" class="flex flex-wrap gap-2"></div>
                </div>
            </div>

            <div class="mt-5">
                <label for="logo" class="block text-sm font-medium">Logo <span class="text-slate-400 font-normal">(optional)</span></label>
                <input type="file" name="logo" id="logo" accept="image/*" class="mt-2 block w-full text-sm text-slate-500 file:mr-3 file:rounded-full file:border-0 file:bg-[#2c4470] file:px-4 file:py-2 file:text-sm file:font-medium file:text-white">
                <p class="mt-1 text-xs text-slate-400">PNG with transparency recommended. Max 10 MB.</p>
            </div>

            <div class="mt-6 flex flex-col sm:flex-row gap-3">
                <button type="submit" class="btn btn-green flex-1 h-12">Add to Cart</button>
                <button type="button" id="download-png" class="btn btn-navy flex-1 h-12">Download PNG</button>
            </div>
            <p class="mt-3 text-xs text-slate-500">Your design is saved with the product in your cart. You can refine it later.</p>
        </form>
    </div>
</section>

<div id="toast" class="fixed bottom-6 left-1/2 -translate-x-1/2 z-50 hidden rounded-full bg-[#042048] px-5 py-3 text-sm text-white shadow-lg"></div>
@endsection

@push('scripts')
<script>
(function () {
    var canvas = document.getElementById('design-canvas');
    if (!canvas) return;
    var ctx = canvas.getContext('2d');
    var W = canvas.width, H = canvas.height;
    var PAD = 120;

    var TEMPLATES = [
        { id: 'minimal',  name: 'Minimal',    bg: '#ffffff', text: '#111827', accent: '#30b054', hFont: 'Georgia, serif',           bFont: 'Arial, sans-serif',        bgStyle: 'solid' },
        { id: 'corporate',name: 'Corporate',  bg: '#042048', text: '#ffffff', accent: '#30b054', hFont: 'Georgia, serif',           bFont: 'Arial, sans-serif',        bgStyle: 'gradient' },
        { id: 'warm',     name: 'Warm',       bg: '#fff7ed', text: '#7c2d12', accent: '#f97316', hFont: 'Georgia, serif',           bFont: 'Verdana, sans-serif',      bgStyle: 'solid' },
        { id: 'bold',     name: 'Bold',       bg: '#facc15', text: '#111111', accent: '#ef4444', hFont: 'Arial, sans-serif',        bFont: 'Arial, sans-serif',        bgStyle: 'dots' },
        { id: 'elegant',  name: 'Elegant',    bg: '#0f172a', text: '#e2e8f0', accent: '#c084fc', hFont: "'Times New Roman', serif", bFont: 'Georgia, serif',           bgStyle: 'grid' },
        { id: 'fresh',    name: 'Fresh',      bg: '#ecfeff', text: '#0f766e', accent: '#06b6d4', hFont: "'Trebuchet MS', sans-serif", bFont: 'Verdana, sans-serif',    bgStyle: 'solid' }
    ];
    var TAGLINES = ['Crafted to Impress', 'Print That Speaks', 'Design. Print. Deliver.', 'Your Brand, Beautifully Printed', 'Ideas Into Impressions', 'Quality You Can Feel'];
    var SUBLINES = ['Founder & Director', 'Premium Quality', 'Since 1998', 'Subam Printers', 'Made With Care', 'Digital Press'];
    var ALIGNS = ['left', 'center', 'right'];

    var state = {
        headline: 'Your Name',
        subline: 'Founder & Director',
        contact: '+91 98765 43210',
        bgColor: '#ffffff',
        textColor: '#2c4470',
        accentColor: '#30b054',
        headlineFont: 'Georgia, serif',
        bodyFont: 'Arial, sans-serif',
        headlineSize: 104,
        sublineSize: 46,
        contactSize: 34,
        align: 'left',
        bgStyle: 'solid',
        showLabel: true,
        showAccent: true,
        showBorder: true,
        positions: {
            label:    { x: PAD,     y: 120 },
            headline: { x: PAD,     y: 440 },
            subline:  { x: PAD,     y: 570 },
            contact:  { x: PAD,     y: 780 },
            logo:     { x: W - PAD, y: 110 }
        }
    };

    var hitboxes = [];
    var selected = null;
    var dragging = null;
    var dragOffset = { x: 0, y: 0 };
    var logoImage = null;
    var undoStack = [];
    var redoStack = [];

    function snap() {
        return JSON.stringify({
            headline: state.headline, subline: state.subline, contact: state.contact,
            bgColor: state.bgColor, textColor: state.textColor, accentColor: state.accentColor,
            headlineFont: state.headlineFont, bodyFont: state.bodyFont,
            headlineSize: state.headlineSize, sublineSize: state.sublineSize, contactSize: state.contactSize,
            align: state.align, bgStyle: state.bgStyle,
            showLabel: state.showLabel, showAccent: state.showAccent, showBorder: state.showBorder,
            positions: state.positions
        });
    }
    function restore(json) {
        var s = JSON.parse(json);
        Object.keys(s).forEach(function (k) { state[k] = s[k]; });
        syncInputs();
        draw();
    }
    function pushUndo() {
        undoStack.push(snap());
        if (undoStack.length > 60) undoStack.shift();
        redoStack = [];
    }
    function syncInputs() {
        setVal('headline', state.headline);
        setVal('subline', state.subline);
        setVal('contact', state.contact);
        setVal('bg_color', state.bgColor);
        setVal('text_color', state.textColor);
        setVal('accent_color', state.accentColor);
        setVal('headline_font', state.headlineFont);
        setVal('body_font', state.bodyFont);
        setVal('headline_size', state.headlineSize);
        setVal('subline_size', state.sublineSize);
        setVal('contact_size', state.contactSize);
        setVal('bg_style', state.bgStyle);
        document.getElementById('show_label').checked = state.showLabel;
        document.getElementById('show_accent').checked = state.showAccent;
        document.getElementById('show_border').checked = state.showBorder;
        document.getElementById('headline_size_val').textContent = state.headlineSize + 'px';
        document.getElementById('subline_size_val').textContent = state.sublineSize + 'px';
        document.getElementById('contact_size_val').textContent = state.contactSize + 'px';
    }
    function setVal(id, v) { var el = document.getElementById(id); if (el) el.value = v; }

    function shade(hex, amt) {
        var c = hex.replace('#', '');
        if (c.length === 3) c = c.split('').map(function (x) { return x + x; }).join('');
        var n = parseInt(c, 16);
        var r = Math.max(0, Math.min(255, (n >> 16) + amt));
        var g = Math.max(0, Math.min(255, ((n >> 8) & 255) + amt));
        var b = Math.max(0, Math.min(255, (n & 255) + amt));
        return 'rgb(' + r + ',' + g + ',' + b + ')';
    }

    function drawBackground() {
        if (state.bgStyle === 'gradient') {
            var g = ctx.createLinearGradient(0, 0, W, H);
            g.addColorStop(0, state.bgColor);
            g.addColorStop(1, shade(state.bgColor, 42));
            ctx.fillStyle = g;
        } else {
            ctx.fillStyle = state.bgColor;
            ctx.fillRect(0, 0, W, H);
        }
        if (state.bgStyle === 'gradient') ctx.fillRect(0, 0, W, H);

        if (state.bgStyle === 'grid') {
            ctx.strokeStyle = 'rgba(255,255,255,0.08)';
            ctx.lineWidth = 2;
            for (var x = 0; x < W; x += 70) { ctx.beginPath(); ctx.moveTo(x, 0); ctx.lineTo(x, H); ctx.stroke(); }
            for (var y = 0; y < H; y += 70) { ctx.beginPath(); ctx.moveTo(0, y); ctx.lineTo(W, y); ctx.stroke(); }
        } else if (state.bgStyle === 'dots') {
            ctx.fillStyle = 'rgba(0,0,0,0.08)';
            for (var dx = 40; dx < W; dx += 56) {
                for (var dy = 40; dy < H; dy += 56) {
                    ctx.beginPath(); ctx.arc(dx, dy, 4, 0, Math.PI * 2); ctx.fill();
                }
            }
        }
    }

    function drawText(key, text, font, size, weight, color, alpha) {
        var p = state.positions[key];
        ctx.font = weight + ' ' + size + 'px ' + font;
        ctx.textAlign = state.align;
        ctx.textBaseline = 'alphabetic';
        var w = ctx.measureText(text).width;
        var hx = state.align === 'center' ? p.x - w / 2 : state.align === 'right' ? p.x - w : p.x;

        ctx.globalAlpha = alpha;
        ctx.fillStyle = color;
        ctx.fillText(text, p.x, p.y);
        ctx.globalAlpha = 1;

        hitboxes.push({ key: key, x: hx, y: p.y - size, w: w, h: size * 1.3 });

        if (selected === key) {
            ctx.strokeStyle = '#38bdf8';
            ctx.lineWidth = 3;
            ctx.setLineDash([10, 7]);
            ctx.strokeRect(hx - 10, p.y - size - 8, w + 20, size * 1.3 + 16);
            ctx.setLineDash([]);
        }
    }

    function draw() {
        hitboxes = [];
        ctx.clearRect(0, 0, W, H);
        drawBackground();

        if (state.showBorder) {
            ctx.strokeStyle = 'rgba(4, 32, 72, 0.18)';
            ctx.lineWidth = 4;
            ctx.strokeRect(40, 40, W - 80, H - 80);
        }

        var option = document.getElementById('slug').options[document.getElementById('slug').selectedIndex];
        var productName = option ? option.textContent.trim() : '';
        if (state.showLabel && productName) {
            drawText('label', productName.toUpperCase(), 'Arial, sans-serif', 30, '600', state.textColor, 0.5);
        }

        drawText('headline', state.headline, state.headlineFont, state.headlineSize, 'bold', state.textColor, 1);

        if (state.showAccent) {
            var hlW = ctx.measureText(state.headline).width;
            ctx.font = 'bold ' + state.headlineSize + 'px ' + state.headlineFont;
            hlW = ctx.measureText(state.headline).width;
            var hp = state.positions.headline;
            var hx = state.align === 'center' ? hp.x - hlW / 2 : state.align === 'right' ? hp.x - hlW : hp.x;
            ctx.fillStyle = state.accentColor;
            ctx.fillRect(hx, hp.y + 24, Math.min(Math.max(160, hlW), W - PAD * 2), 12);
        }

        drawText('subline', state.subline, state.bodyFont, state.sublineSize, '500', state.textColor, 0.85);
        drawText('contact', state.contact, state.bodyFont, state.contactSize, '400', state.textColor, 0.7);

        if (logoImage && logoImage.width && logoImage.height) {
            var maxW = 240, maxH = 140;
            var ratio = Math.min(maxW / logoImage.width, maxH / logoImage.height, 1);
            var lw = logoImage.width * ratio, lh = logoImage.height * ratio;
            var lp = state.positions.logo;
            ctx.drawImage(logoImage, lp.x - lw, lp.y, lw, lh);
            hitboxes.push({ key: 'logo', x: lp.x - lw, y: lp.y, w: lw, h: lh });
            if (selected === 'logo') {
                ctx.strokeStyle = '#38bdf8';
                ctx.lineWidth = 3;
                ctx.setLineDash([10, 7]);
                ctx.strokeRect(lp.x - lw - 6, lp.y - 6, lw + 12, lh + 12);
                ctx.setLineDash([]);
            }
        }
    }

    function applyAlign(align) {
        pushUndo();
        state.align = align;
        var x = align === 'left' ? PAD : align === 'center' ? W / 2 : W - PAD;
        state.positions.headline.x = x;
        state.positions.subline.x = x;
        state.positions.contact.x = x;
        draw();
    }

    function applyTemplate(t) {
        pushUndo();
        state.bgColor = t.bg;
        state.textColor = t.text;
        state.accentColor = t.accent;
        state.headlineFont = t.hFont;
        state.bodyFont = t.bFont;
        state.bgStyle = t.bgStyle;
        syncInputs();
        draw();
        showToast(t.name + ' template applied');
    }

    function aiGenerate() {
        pushUndo();
        var t = TEMPLATES[Math.floor(Math.random() * TEMPLATES.length)];
        state.bgColor = t.bg;
        state.textColor = t.text;
        state.accentColor = t.accent;
        state.headlineFont = t.hFont;
        state.bodyFont = t.bFont;
        state.bgStyle = t.bgStyle;
        state.headline = TAGLINES[Math.floor(Math.random() * TAGLINES.length)];
        state.subline = SUBLINES[Math.floor(Math.random() * SUBLINES.length)];
        state.align = ALIGNS[Math.floor(Math.random() * ALIGNS.length)];
        var x = state.align === 'left' ? PAD : state.align === 'center' ? W / 2 : W - PAD;
        state.positions.headline.x = x;
        state.positions.subline.x = x;
        state.positions.contact.x = x;
        syncInputs();
        draw();
        showToast('AI generated a new concept');
    }

    function updatePrice() {
        var sel = document.getElementById('slug');
        var opt = sel.options[sel.selectedIndex];
        var base = Number(opt.dataset.price || 0);
        var qty = Number(document.getElementById('qty').value || 100);
        var total = Math.round(base * qty / 100);
        document.getElementById('preview-product').textContent = opt.dataset.title || opt.textContent;
        document.getElementById('preview-spec').textContent = opt.dataset.spec || '';
        document.getElementById('preview-total').textContent = '\u20B9 ' + total.toLocaleString('en-IN');
        document.getElementById('preview-unit').textContent = 'for ' + qty + ' pcs';
    }

    var toastTimer = null;
    function showToast(msg) {
        var t = document.getElementById('toast');
        t.textContent = msg;
        t.classList.remove('hidden');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(function () { t.classList.add('hidden'); }, 2200);
    }

    // ---- templates + palettes ----
    var grid = document.getElementById('template-grid');
    TEMPLATES.forEach(function (t) {
        var b = document.createElement('button');
        b.type = 'button';
        b.className = 'rounded-xl border border-slate-200 p-3 text-left hover:border-[#2c4470]/40 hover:shadow-sm transition';
        b.innerHTML = '<span class="block h-10 rounded-lg mb-2" style="background:linear-gradient(135deg,' + t.bg + ' 0%,' + t.bg + ' 55%,' + t.accent + ' 55%,' + t.accent + ' 100%)"></span>' +
                      '<span class="text-sm font-medium">' + t.name + '</span>';
        b.addEventListener('click', function () { applyTemplate(t); });
        grid.appendChild(b);
    });

    var palRow = document.getElementById('palette-row');
    TEMPLATES.forEach(function (t) {
        var b = document.createElement('button');
        b.type = 'button';
        b.className = 'size-9 rounded-full border border-slate-200';
        b.style.background = 'linear-gradient(135deg,' + t.bg + ' 50%,' + t.accent + ' 50%)';
        b.title = t.name;
        b.addEventListener('click', function () {
            pushUndo();
            state.bgColor = t.bg; state.textColor = t.text; state.accentColor = t.accent;
            syncInputs(); draw();
        });
        palRow.appendChild(b);
    });

    // ---- tabs ----
    var tabs = document.querySelectorAll('.tab-btn');
    function setTab(name) {
        tabs.forEach(function (btn) { btn.classList.toggle('bg-white', btn.dataset.tab === name); btn.classList.toggle('shadow-sm', btn.dataset.tab === name); });
        document.querySelectorAll('.panel').forEach(function (p) { p.classList.toggle('hidden', p.dataset.panel !== name); });
    }
    tabs.forEach(function (btn) { btn.addEventListener('click', function () { setTab(btn.dataset.tab); }); });
    setTab('templates');

    // ---- bindings ----
    function bindText(id, key) {
        var el = document.getElementById(id);
        el.addEventListener('input', function () { state[key] = el.value; draw(); });
        el.addEventListener('change', function () { pushUndo(); });
    }
    bindText('headline', 'headline');
    bindText('subline', 'subline');
    bindText('contact', 'contact');

    function bindColor(id, key) {
        var el = document.getElementById(id);
        el.addEventListener('input', function () { state[key] = el.value; draw(); });
        el.addEventListener('change', function () { pushUndo(); });
    }
    bindColor('bg_color', 'bgColor');
    bindColor('text_color', 'textColor');
    bindColor('accent_color', 'accentColor');

    function bindSelect(id, key) {
        var el = document.getElementById(id);
        el.addEventListener('change', function () { pushUndo(); state[key] = el.value; draw(); });
    }
    bindSelect('headline_font', 'headlineFont');
    bindSelect('body_font', 'bodyFont');
    bindSelect('bg_style', 'bgStyle');

    function bindRange(id, key, labelId) {
        var el = document.getElementById(id);
        el.addEventListener('input', function () {
            state[key] = Number(el.value);
            document.getElementById(labelId).textContent = el.value + 'px';
            draw();
        });
        el.addEventListener('change', function () { pushUndo(); });
    }
    bindRange('headline_size', 'headlineSize', 'headline_size_val');
    bindRange('subline_size', 'sublineSize', 'subline_size_val');
    bindRange('contact_size', 'contactSize', 'contact_size_val');

    ['show_label:showLabel', 'show_accent:showAccent', 'show_border:showBorder'].forEach(function (pair) {
        var parts = pair.split(':');
        var el = document.getElementById(parts[0]);
        el.addEventListener('change', function () { pushUndo(); state[parts[1]] = el.checked; draw(); });
    });

    document.querySelectorAll('.align-btn').forEach(function (btn) { btn.addEventListener('click', function () { applyAlign(btn.dataset.align); }); });

    document.getElementById('ai-generate').addEventListener('click', aiGenerate);
    document.getElementById('reset-design').addEventListener('click', function () {
        pushUndo();
        state.headline = 'Your Name'; state.subline = 'Founder & Director'; state.contact = '+91 98765 43210';
        state.bgColor = '#ffffff'; state.textColor = '#2c4470'; state.accentColor = '#30b054';
        state.headlineFont = 'Georgia, serif'; state.bodyFont = 'Arial, sans-serif';
        state.headlineSize = 104; state.sublineSize = 46; state.contactSize = 34;
        state.align = 'left'; state.bgStyle = 'solid';
        state.showLabel = true; state.showAccent = true; state.showBorder = true;
        state.positions = {
            label: { x: PAD, y: 120 }, headline: { x: PAD, y: 440 }, subline: { x: PAD, y: 570 },
            contact: { x: PAD, y: 780 }, logo: { x: W - PAD, y: 110 }
        };
        logoImage = null;
        document.getElementById('logo').value = '';
        syncInputs(); draw(); showToast('Design reset');
    });

    document.getElementById('undo').addEventListener('click', function () {
        if (!undoStack.length) return;
        redoStack.push(snap());
        restore(undoStack.pop());
    });
    document.getElementById('redo').addEventListener('click', function () {
        if (!redoStack.length) return;
        undoStack.push(snap());
        restore(redoStack.pop());
    });

    document.getElementById('slug').addEventListener('change', updatePrice);
    document.getElementById('qty').addEventListener('change', updatePrice);

    document.getElementById('logo').addEventListener('change', function (e) {
        var file = e.target.files && e.target.files[0];
        if (!file) { logoImage = null; draw(); return; }
        if (file.type.indexOf('image/') !== 0) { logoImage = null; draw(); return; }
        var reader = new FileReader();
        reader.onload = function (ev) {
            var img = new Image();
            img.onload = function () { logoImage = img; draw(); };
            img.src = ev.target.result;
        };
        reader.readAsDataURL(file);
    });

    document.getElementById('download-png').addEventListener('click', function () {
        var link = document.createElement('a');
        link.download = 'subam-design.png';
        link.href = canvas.toDataURL('image/png');
        link.click();
        showToast('Design downloaded');
    });

    // ---- drag on canvas ----
    function pointerPos(e) {
        var r = canvas.getBoundingClientRect();
        return { x: (e.clientX - r.left) * (W / r.width), y: (e.clientY - r.top) * (H / r.height) };
    }
    canvas.addEventListener('pointerdown', function (e) {
        var p = pointerPos(e);
        for (var i = hitboxes.length - 1; i >= 0; i--) {
            var hb = hitboxes[i];
            if (p.x >= hb.x && p.x <= hb.x + hb.w && p.y >= hb.y && p.y <= hb.y + hb.h) {
                selected = hb.key;
                dragging = hb.key;
                pushUndo();
                dragOffset.x = p.x - state.positions[hb.key].x;
                dragOffset.y = p.y - state.positions[hb.key].y;
                canvas.setPointerCapture(e.pointerId);
                canvas.style.cursor = 'grabbing';
                draw();
                return;
            }
        }
        selected = null;
        draw();
    });
    canvas.addEventListener('pointermove', function (e) {
        if (!dragging) {
            var p = pointerPos(e);
            var over = false;
            for (var i = hitboxes.length - 1; i >= 0; i--) {
                var hb = hitboxes[i];
                if (p.x >= hb.x && p.x <= hb.x + hb.w && p.y >= hb.y && p.y <= hb.y + hb.h) { over = true; break; }
            }
            canvas.style.cursor = over ? 'grab' : 'default';
            return;
        }
        var pos = pointerPos(e);
        state.positions[dragging].x = Math.max(20, Math.min(W - 20, pos.x - dragOffset.x));
        state.positions[dragging].y = Math.max(30, Math.min(H - 20, pos.y - dragOffset.y));
        draw();
    });
    function endDrag(e) {
        if (dragging) {
            dragging = null;
            canvas.style.cursor = 'grab';
            try { canvas.releasePointerCapture(e.pointerId); } catch (err) {}
        }
    }
    canvas.addEventListener('pointerup', endDrag);
    canvas.addEventListener('pointercancel', endDrag);

    canvas.addEventListener('keydown', function (e) {
        if (!selected) return;
        var step = e.shiftKey ? 20 : 5;
        var p = state.positions[selected];
        if (e.key === 'ArrowLeft') { p.x -= step; }
        else if (e.key === 'ArrowRight') { p.x += step; }
        else if (e.key === 'ArrowUp') { p.y -= step; }
        else if (e.key === 'ArrowDown') { p.y += step; }
        else { return; }
        e.preventDefault();
        draw();
    });

    document.getElementById('design-form').addEventListener('submit', function () {
        document.getElementById('design_data').value = JSON.stringify({
            headlineFont: state.headlineFont, bodyFont: state.bodyFont,
            headlineSize: state.headlineSize, sublineSize: state.sublineSize, contactSize: state.contactSize,
            align: state.align, bgStyle: state.bgStyle,
            showLabel: state.showLabel, showAccent: state.showAccent, showBorder: state.showBorder,
            positions: state.positions
        });
    });

    syncInputs();
    updatePrice();
    draw();
})();
</script>
@endpush
