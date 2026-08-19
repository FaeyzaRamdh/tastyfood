@extends('layouts.admin')

@section('title', 'Tambah Galeri')
@section('page_title', 'Tambah Foto ke Galeri')

@section('content')
    <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 max-w-lg">

        <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase mb-2">Pilih Foto</label>
                <input type="file" name="image" accept="image/*" required class="w-full border rounded-lg p-2.5 text-sm">
            </div>

            <div class="flex space-x-4">
                <button type="submit"
                    class="bg-black text-white text-xs font-bold uppercase px-6 py-3 rounded-lg hover:bg-gray-800">
                    Upload Foto
                </button>
                <a href="{{ route('admin.gallery.index') }}"
                    class="bg-gray-200 text-gray-700 text-xs font-bold uppercase px-6 py-3 rounded-lg hover:bg-gray-300">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
