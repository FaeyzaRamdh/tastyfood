@extends('layouts.admin')

@section('title', 'Kelola Berita')
@section('page_title', 'Kelola Berita')

@section('content')

    <div class="flex justify-end mb-6">
        <a href="{{ route('admin.news.create') }}"
            class="bg-black text-white text-xs font-bold uppercase px-6 py-3 rounded-lg hover:bg-gray-800 transition">
            + Tambah Berita
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100 text-xs uppercase font-bold text-gray-500">
                    <th class="p-4">Gambar</th>
                    <th class="p-4">Judul</th>
                    <th class="p-4">Konten Singkat</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm">
                @forelse($news as $item)
                    <tr>
                        <td class="p-4 w-24">
                            <img src="{{ Storage::url($item->image) }}" alt="{{ $item->title }}"
                                class="w-16 h-12 object-cover rounded-lg">
                        </td>
                        <td class="p-4 font-bold text-gray-800 max-w-xs truncate">{{ $item->title }}</td>
                        <td class="p-4 text-gray-500 max-w-md truncate">{{ strip_tags($item->content) }}</td>
                        <td class="p-4 text-center space-x-2">
                            <a href="{{ route('admin.news.edit', $item->id) }}"
                                class="text-blue-600 font-bold text-xs uppercase hover:underline">Edit</a>
                            <form action="{{ route('admin.news.destroy', $item->id) }}" method="POST" class="inline"
                                onsubmit="return confirm('Yakin hapus berita ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="text-red-600 font-bold text-xs uppercase hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-8 text-center text-gray-400 font-medium">Belum ada berita. Silakan
                            tambah berita baru.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
