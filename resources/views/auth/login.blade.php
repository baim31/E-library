<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - BookShelf</title>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@vite(['resources/css/app.css','resources/js/app.js'])

<style>
body{
    background: radial-gradient(circle at top,#1f2937,#020617);
}
</style>

</head>

<body class="min-h-screen flex items-center justify-center font-sans">

@if(session('error'))
<script>
Swal.fire({
title:'Login Gagal',
text:"{{ session('error') }}",
icon:'error'
});
</script>
@endif


<div class="w-full max-w-4xl bg-white/5 backdrop-blur-xl border border-white/10 rounded-3xl shadow-2xl grid md:grid-cols-2 overflow-hidden">

<!-- LEFT SIDE -->
<div class="hidden md:flex flex-col justify-center items-center bg-gradient-to-br from-indigo-500 to-blue-600 p-10 text-white">

<h1 class="text-3xl font-bold mb-3">
E-library
</h1>

<p class="text-sm text-blue-100 text-center leading-relaxed">
Tempat terbaik untuk menyimpan dan
mengelola koleksi buku favoritmu.
</p>

<div class="mt-8 text-6xl">
📚
</div>

</div>


<!-- RIGHT SIDE -->
<div class="p-10">

<h2 class="text-2xl font-bold text-white mb-1">
Login Account
</h2>

<p class="text-gray-400 text-sm mb-8">
Masukkan email dan password kamu
</p>


<form action="{{ route('action.login') }}" method="POST" class="space-y-5">
@csrf


<!-- EMAIL -->
<div>
<label class="text-xs text-gray-400 uppercase">Email</label>

<input
type="email"
name="email"
value="{{ old('email') }}"
placeholder="email@example.com"
class="w-full mt-1 px-4 py-3 rounded-lg bg-white/10 border border-white/10 text-white focus:ring-2 focus:ring-indigo-500 outline-none"
/>

@error('email')
<p class="text-red-400 text-xs mt-1">{{ $message }}</p>
@enderror
</div>


<!-- PASSWORD -->
<div>
<label class="text-xs text-gray-400 uppercase">Password</label>

<input
type="password"
name="password"
placeholder="********"
class="w-full mt-1 px-4 py-3 rounded-lg bg-white/10 border border-white/10 text-white focus:ring-2 focus:ring-indigo-500 outline-none"
/>

@error('password')
<p class="text-red-400 text-xs mt-1">{{ $message }}</p>
@enderror
</div>


<!-- REMEMBER -->
<div class="flex justify-between items-center text-sm">

<label class="flex items-center gap-2 text-gray-400">
<input type="checkbox" class="accent-indigo-500">
Remember me
</label>

<a href="#" class="text-indigo-400 hover:text-indigo-300">
Forgot password?
</a>

</div>


<!-- BUTTON -->
<button
type="submit"
class="w-full py-3 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white font-semibold transition"
>
Login
</button>

</form>


<!-- REGISTER -->
<p class="text-center text-sm text-gray-400 mt-6">
Belum punya akun?
<a href="{{ route('auth.register') }}" class="text-indigo-400 hover:text-indigo-300">
Daftar
</a>
</p>

</div>

</div>

</body>
</html>