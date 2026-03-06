@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-[#0d0f14] flex items-center justify-center px-4 py-10">

<div class="w-full max-w-xl">

{{-- Title --}}
<div class="text-center mb-8">
    <h1 class="text-3xl font-bold text-white">Edit Author</h1>
    <p class="text-sm text-gray-400 mt-1">
        Mengubah data author: <span class="text-[#6c8cff] font-semibold">{{ $edit->name_author }}</span>
    </p>
</div>


{{-- Card --}}
<div class="bg-[#1a1d27] border border-white/10 rounded-2xl shadow-xl p-8">


@if($errors->any())
<div class="mb-5 bg-red-500/10 border border-red-400/30 text-red-400 p-3 rounded-lg text-sm">
<ul class="list-disc ml-4">
@foreach($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
</div>
@endif


<form action="{{ route('penulis.update', $edit->id) }}" method="POST" class="space-y-5">
@csrf
@method('PUT')


{{-- Author Name --}}
<div>
<label class="block text-sm text-gray-300 mb-1">
Author Name
</label>

<input
type="text"
name="name_author"
value="{{ old('name_author',$edit->name_author) }}"
placeholder="Masukkan nama author"
class="w-full bg-[#111318] border border-white/10 text-white px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#6c8cff]"
>
</div>


{{-- Age --}}
<div>
<label class="block text-sm text-gray-300 mb-1">
Umur
</label>

<input
type="number"
name="age"
value="{{ old('age',$edit->age) }}"
placeholder="Masukkan umur"
class="w-full bg-[#111318] border border-white/10 text-white px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#6c8cff]"
>
</div>


{{-- Alamat --}}
<div>
<label class="block text-sm text-gray-300 mb-1">
Alamat
</label>

<textarea
name="alamat"
rows="3"
placeholder="Masukkan alamat lengkap"
class="w-full bg-[#111318] border border-white/10 text-white px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#6c8cff]"
>{{ old('alamat',$edit->alamat) }}</textarea>
</div>


{{-- Buttons --}}
<div class="flex gap-3 pt-3">

<button
type="submit"
class="flex-1 bg-[#6c8cff] hover:bg-[#8aa4ff] text-white font-semibold py-3 rounded-lg transition"
>
Update Author
</button>

<a
href="{{ route('penulis.index') }}"
class="flex-1 text-center bg-gray-700 hover:bg-gray-600 text-white py-3 rounded-lg transition"
>
Cancel
</a>

</div>

</form>

</div>


{{-- Back --}}
<div class="text-center mt-6">
<a href="{{ route('penulis.index') }}" class="text-sm text-gray-400 hover:text-white">
← Kembali ke daftar author
</a>
</div>


</div>
</div>

@endsection