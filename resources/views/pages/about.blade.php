@extends('layouts.app')
@section('title', 'About Us')

@section('content')
@include('partials.crumbs', ['crumbs' => [
    ['label' => 'Home', 'url' => route('home')],
    ['label' => 'About Us'],
]])

<section class="container-site pb-10 grid lg:grid-cols-2 gap-8 items-center mt-4">
    <div>
        <p class="text-[#30b054] tracking-[0.2em] text-sm font-semibold">ABOUT SUBAM PRINTERS</p>
        <h1 class="font-serif text-5xl mt-3 leading-tight">Bringing Your Ideas to Print</h1>
        <p class="mt-4 text-slate-500 max-w-xl">Quality printing solutions for businesses, institutions and individuals. From design to print, we help bring your ideas to life.</p>
        <div class="mt-8 space-y-3">
            @foreach ([
                ['Quality Prints', 'High quality output with consistent results'],
                ['Wide Range Of Products', 'One stop solution for all printing needs'],
                ['Custom Solutions', 'Tailored to your requirements'],
            ] as $item)
                <div class="card p-4 flex gap-3 items-start">
                    <span class="size-9 rounded-xl bg-emerald-50 text-[#30b054] grid place-items-center">✓</span>
                    <div>
                        <h3 class="font-semibold">{{ $item[0] }}</h3>
                        <p class="text-sm text-slate-500">{{ $item[1] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <img src="{{ asset('images/about/press-stack.jpg') }}" alt="Printed stacks" class="rounded-[28px] w-full h-[460px] object-cover">
</section>

<div class="bg-[#30b054] text-white overflow-hidden">
    <div class="trust-marquee py-3 text-sm font-semibold tracking-[0.22em]">
        <span>PREMIUM PRINTING · CUSTOM DESIGNS · FAST DELIVERY · HIGH-QUALITY PRINTS · SUBAM PRINTERS · PREMIUM PRINTING · CUSTOM DESIGNS · FAST DELIVERY · HIGH-QUALITY PRINTS · </span>
    </div>
</div>

<section class="container-site py-16 grid lg:grid-cols-2 gap-10 items-center">
    <img src="{{ asset('images/about/office.jpg') }}" alt="Subam Printers office" class="rounded-[28px] w-full h-[380px] object-cover">
    <div>
        <p class="text-[#30b054] tracking-[0.2em] text-sm font-semibold">OUR STORY</p>
        <h2 class="font-serif text-4xl mt-2">A Passion for Printing</h2>
        <p class="mt-4 text-slate-500 leading-7">Subam Printers is a trusted name in the printing industry, offering complete printing and finishing solutions under one roof. With a combination of advanced machinery, skilled professionals and a customer focused approach, we deliver high quality print products for businesses, institutions and individuals.</p>
    </div>
</section>

<section class="container-site pb-10 grid md:grid-cols-3 gap-5 text-center">
    @foreach ([['50+', 'Years of Experience'], ['25+', 'Printing Machines'], ['10,000+', 'Happy Customers']] as $stat)
        <div class="card py-8">
            <p class="font-serif text-4xl text-[#2c4470]">{{ $stat[0] }}</p>
            <p class="text-sm text-slate-500 mt-1">{{ $stat[1] }}</p>
        </div>
    @endforeach
</section>

<section class="container-site py-10 grid lg:grid-cols-2 gap-10 items-center">
    <div>
        <p class="text-[#30b054] tracking-[0.2em] text-sm font-semibold">ABOUT SUBAM PRINTERS</p>
        <h2 class="font-serif text-4xl mt-2">Our Mission</h2>
        <p class="mt-3 text-slate-500">To deliver high quality printing solutions with innovation, reliability and customer satisfaction.</p>
        <h2 class="font-serif text-4xl mt-8">Our Vision</h2>
        <p class="mt-3 text-slate-500">To be a leading printing partner, known for quality, technology and creativity.</p>
    </div>
    <img src="{{ asset('images/about/dart.jpg') }}" alt="Mission" class="rounded-[28px] w-full h-[320px] object-cover">
</section>

<section class="container-site py-10 text-center pb-16">
    <p class="text-[#30b054] tracking-[0.2em] text-sm font-semibold">OUR VALUES</p>
    <h2 class="font-serif text-4xl mt-2">What Drives Us</h2>
    <p class="text-slate-500 mt-3 max-w-2xl mx-auto">Our values guide everything we do, from the quality we deliver to the relationships we build with our customers.</p>
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-10 text-left">
        @foreach ([
            ['Quality', 'Consistent and reliable print output.', 'images/values/quality.png'],
            ['Customer Focus', 'Understanding and meeting your needs.', 'images/values/customer-focus.png'],
            ['Innovation', 'Adopting new technology and creative ideas.', 'images/values/innovation.png'],
            ['Trust', 'Building long term relationships.', 'images/values/trust.png'],
        ] as $value)
            <article class="card p-5">
                <div class="size-12 rounded-2xl bg-[#30b054] grid place-items-center mb-3 p-2">
                    <img src="{{ asset($value[2]) }}" alt="" class="size-full object-contain">
                </div>
                <h3 class="font-semibold">{{ $value[0] }}</h3>
                <p class="text-sm text-slate-500 mt-2">{{ $value[1] }}</p>
            </article>
        @endforeach
    </div>
</section>
@endsection
