<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>OTP Verification | Subam Printers</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen relative">
    <img src="{{ asset('images/auth/bg.jpg') }}" class="absolute inset-0 w-full h-full object-cover" alt="">
    <div class="absolute inset-0 bg-black/25"></div>
    <a href="{{ route('register') }}" class="relative z-10 inline-flex mt-8 ml-8 h-10 px-5 rounded-full bg-[#ef4444] text-white items-center font-medium">Back</a>
    <div class="relative z-10 min-h-[80vh] grid place-items-center p-4">
        <div class="w-full max-w-4xl grid md:grid-cols-2 overflow-hidden rounded-[28px] shadow-2xl bg-white">
            <div class="relative min-h-[420px]">
                <img src="{{ asset('images/auth/factory.jpg') }}" class="absolute inset-0 w-full h-full object-cover" alt="">
                <div class="auth-wave"></div>
            </div>
            <form action="{{ route('verify') }}" method="post" class="p-8 md:p-10">
                @csrf
                <h1 class="font-serif text-3xl text-[#2c4470] text-center">OTP Verification</h1>
                <p class="text-center text-sm text-slate-500 mt-3">We have sent a 6-digit verification code to your registered email</p>
                <div class="flex justify-center gap-2 mt-8">
                    @foreach (range(1,6) as $n)
                        <input class="size-11 text-center rounded-xl border border-slate-200 text-lg" name="otp[]" maxlength="1" inputmode="numeric" aria-label="Digit {{ $n }}">
                    @endforeach
                </div>
                <p class="text-center text-sm mt-5 text-slate-500">Didn't receive the code? <a href="{{ route('otp') }}" class="text-[#2c4470] font-medium">Resend OTP</a></p>
                <button class="btn btn-navy w-full h-12 mt-8">Verify</button>
            </form>
        </div>
    </div>
</body>
</html>
