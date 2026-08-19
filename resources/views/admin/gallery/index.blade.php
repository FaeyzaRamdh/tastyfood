@extends('layouts.admin')

@section('title', 'Kelola Galeri')
@section('page_title', 'Kelola Galeri Foto')

@section('content')
    <div class="flex justify-end mb-6">
        <a href="{{ route('admin.gallery.create') }}"
            class="bg-black text-white text-xs font-bold uppercase px-6 py-3 rounded-lg hover:bg-gray-800 transition">
            + Tambah Foto Galeri
        </a>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        @forelse($galleries as $item)
            <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 flex flex-col justify-between space-y-4">
                <div>
                    <div class="aspect-square rounded-xl overflow-hidden mb-3 bg-gray-100">
                        <img src="{{ Storage::url($item->image) }}" alt="Galeri Foto" class="w-full h-full object-cover">
                    </div>
                    @if ($item->title)
                        <p class="text-xs font-semibold text-gray-700 truncate">{{ $item->title }}</p>
                    @endif
                </div>

                <div class="flex space-x-2">
                    <a href="{{ route('admin.gallery.edit', $item->id) }}"
                        class="flex-1 text-center bg-gray-100 text-gray-700 font-bold text-xs uppercase py-2 rounded-lg hover:bg-gray-200 transition">
                        Edit
                    </a>

                    <form action="{{ route('admin.gallery.destroy', $item->id) }}" method="POST" class="flex-1"
                        onsubmit="return confirm('Hapus foto ini dari galeri?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="w-full bg-red-50 text-red-600 font-bold text-xs uppercase py-2 rounded-lg hover:bg-red-100 transition">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-4 bg-white p-8 rounded-2xl text-center text-gray-400 font-medium">
                Belum ada foto di galeri.
            </div>
        @endforelse
    </div>
@endsection
