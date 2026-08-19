@extends('layouts.admin')

@section('title', 'Edit Foto Galeri')
@section('page_title', 'Edit Foto Galeri')

@section('content')
    <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 max-w-lg">
        <form action="{{ route('admin.gallery.update', $gallery->id) }}" method="POST" enctype="multipart/form-data"
            class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold uppercase mb-2">Foto Saat Ini</label>
                @if ($gallery->image)
                    <div class="mb-3 w-32 h-32 rounded-lg overflow-hidden border border-gray-200">
                        <img src="{{ Storage::url($gallery->image) }}" alt="Preview Foto" class="w-full h-full object-cover">
                    </div>
                @endif
                <input type="file" name="image" accept="image/*" class="w-full border rounded-lg p-2.5 text-sm">
                <span class="text-[10px] text-gray-400 italic mt-1 block">*Kosongkan jika tidak ingin mengganti foto.</span>
            </div>

            <div class="flex space-x-4">
                <button type="submit"
                    class="bg-black text-white text-xs font-bold uppercase px-6 py-3 rounded-lg hover:bg-gray-800 transition">
                    Update Foto
                </button>
                <a href="{{ route('admin.gallery.index') }}"
                    class="bg-gray-200 text-gray-700 text-xs font-bold uppercase px-6 py-3 rounded-lg hover:bg-gray-300 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
