<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome | Subam Printers</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen relative">
    <img src="{{ asset('images/auth/bg.jpg') }}" class="absolute inset-0 w-full h-full object-cover" alt="">
    <div class="absolute inset-0 bg-black/25"></div>
    <a href="{{ route('home') }}" class="relative z-10 inline-flex mt-8 ml-8 h-10 px-5 rounded-full bg-[#ef4444] text-white items-center font-medium">Back</a>
    <div class="relative z-10 min-h-[80vh] grid place-items-center p-4">
        <div class="w-full max-w-4xl grid md:grid-cols-2 overflow-hidden rounded-[28px] shadow-2xl bg-white">
            <div class="relative min-h-[420px]">
                <img src="{{ asset('images/auth/factory.jpg') }}" class="absolute inset-0 w-full h-full object-cover" alt="">
                <div class="auth-wave"></div>
            </div>
            <form action="{{ route('welcome.save') }}" method="post" class="p-8 md:p-10">
                @csrf
                <h1 class="font-serif text-3xl text-[#2c4470] text-center">Welcome!</h1>
                @if ($errors->any())
                    <p class="mt-4 text-sm text-rose-500 text-center">{{ $errors->first() }}</p>
                @endif
                <label class="block mt-8 text-sm">Full Name</label>
                <input class="input mt-2" name="name" value="{{ old('name', $user['name'] ?? '') }}" placeholder="Enter Your Full Name" required>
                <label class="block mt-5 text-sm">Email Address</label>
                <input class="input mt-2" type="email" name="email" value="{{ old('email', $user['email'] ?? '') }}" placeholder="you@example.com">
                <label class="block mt-5 text-sm">Phone Number</label>
                <input class="input mt-2" name="phone" value="{{ old('phone') }}" placeholder="Enter Your Phone Number">
                <button class="btn btn-navy w-full h-12 mt-8">Save & Continue</button>
            </form>
        </div>
    </div>
</body>
</html>
