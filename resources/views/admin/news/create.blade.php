@extends('layouts.admin')

@section('title', 'Tambah Berita')
@section('page_title', 'Tambah Berita Baru')

@section('content')
    <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 max-w-3xl">
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mb-6 text-xs font-bold">
                <p class="mb-1 uppercase tracking-wider">Gagal Menyimpan Berita:</p>
                <ul class="list-disc pl-5 space-y-1 font-normal">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            ...

            <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase mb-2">Judul Berita</label>
                    <input type="text" name="title" required
                        class="w-full border rounded-lg p-3 text-sm focus:outline-none focus:border-black">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase mb-2">Gambar Berita</label>
                    <input type="file" name="image" accept="image/*" required
                        class="w-full border rounded-lg p-2.5 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase mb-2">Isi Berita</label>
                    <textarea name="content" rows="6" required
                        class="w-full border rounded-lg p-3 text-sm focus:outline-none focus:border-black"></textarea>
                </div>

                <div class="flex space-x-4">
                    <button type="submit"
                        class="bg-black text-white text-xs font-bold uppercase px-6 py-3 rounded-lg hover:bg-gray-800">
                        Simpan Berita
                    </button>
                    <a href="{{ route('admin.news.index') }}"
                        class="bg-gray-200 text-gray-700 text-xs font-bold uppercase px-6 py-3 rounded-lg hover:bg-gray-300">
                        Batal
                    </a>
                </div>
            </form>
    </div>
@endsection
