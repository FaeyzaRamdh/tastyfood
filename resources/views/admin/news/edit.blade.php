@extends('layouts.admin')

@section('title', 'Edit Berita')
@section('page_title', 'Edit Berita')

@section('content')
    <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 max-w-3xl">
        <form action="{{ route('admin.news.update', $news->id) }}" method="POST" enctype="multipart/form-data"
            class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold uppercase mb-2">Judul Berita</label>
                <input type="text" name="title" value="{{ old('title', $news->title) }}" required
                    class="w-full border rounded-lg p-3 text-sm focus:outline-none focus:border-black">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase mb-2">Gambar Saat Ini</label>
                @if ($news->image)
                    <div class="mb-3 w-40 h-28 rounded-lg overflow-hidden border border-gray-200">
                        <img src="{{ Storage::url($news->image) }}" alt="Preview Gambar" class="w-full h-full object-cover">
                    </div>
                @endif
                <input type="file" name="image" accept="image/*" class="w-full border rounded-lg p-2.5 text-sm">
                <span class="text-[10px] text-gray-400 italic mt-1 block">*Kosongkan jika tidak ingin mengganti
                    gambar.</span>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase mb-2">Isi Berita</label>
                <textarea name="content" rows="6" required
                    class="w-full border rounded-lg p-3 text-sm focus:outline-none focus:border-black">{{ old('content', $news->content) }}</textarea>
            </div>

            <div class="flex space-x-4">
                <button type="submit"
                    class="bg-black text-white text-xs font-bold uppercase px-6 py-3 rounded-lg hover:bg-gray-800 transition">
                    Update Berita
                </button>
                <a href="{{ route('admin.news.index') }}"
                    class="bg-gray-200 text-gray-700 text-xs font-bold uppercase px-6 py-3 rounded-lg hover:bg-gray-300 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
