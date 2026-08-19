@extends('layouts.admin')

@section('title', 'Kelola Pesan Masuk')
@section('page_title', 'Pesan Masuk')

@section('content')
    {{-- PEMBUNGKUS UTAMA DENGAN ALPINE.JS STATE --}}
    <div x-data="{ openModal: false, selectedMessage: {} }" class="p-6 bg-white rounded-2xl shadow-sm space-y-6">

        <h1 class="text-2xl font-bold text-gray-800">Daftar Pesan Masuk</h1>

        @if (session('success'))
            <div class="p-4 bg-green-100 text-green-700 rounded-xl text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        {{-- TABEL DAFTAR PESAN --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b text-gray-400 text-xs uppercase tracking-wider">
                        <th class="py-3 px-4">Nama</th>
                        <th class="py-3 px-4">Email</th>
                        <th class="py-3 px-4">Subjek</th>
                        <th class="py-3 px-4">Tanggal</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y text-sm text-gray-700">
                    @forelse($messages as $item)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="py-4 px-4 font-semibold text-gray-900">{{ $item->name }}</td>
                            <td class="py-4 px-4 text-gray-500">{{ $item->email }}</td>
                            <td class="py-4 px-4 text-gray-700 font-medium">{{ $item->subject }}</td>
                            <td class="py-4 px-4 text-gray-400 text-xs">
                                {{ $item->created_at->format('d M Y, H:i') }}
                            </td>

                            {{-- DROPDOWN TITIK 3 --}}
                            <td class="py-4 px-4 text-center relative" x-data="{ openDropdown: false }">
                                <button @click="openDropdown = !openDropdown"
                                    class="p-2 hover:bg-gray-200 rounded-full transition focus:outline-none">
                                    <svg class="w-5 h-5 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path
                                            d="M10 6a2 2 0 110-4 2 2 0 010 4zm0 6a2 2 0 110-4 2 2 0 010 4zm0 6a2 2 0 110-4 2 2 0 010 4z" />
                                    </svg>
                                </button>

                                {{-- MENU DROPDOWN --}}
                                <div x-show="openDropdown" @click.outside="openDropdown = false" x-transition
                                    class="absolute right-6 top-10 w-36 bg-white border border-gray-100 rounded-xl shadow-lg z-30 py-2 text-left">

                                    {{-- Opsi Detail (Icon Mata) --}}
                                    <button
                                        @click="
                                            selectedMessage = {
                                                name: '{{ addslashes($item->name) }}',
                                                email: '{{ addslashes($item->email) }}',
                                                subject: '{{ addslashes($item->subject) }}',
                                                date: '{{ $item->created_at->format('d F Y - H:i WIB') }}',
                                                message: `{{ addslashes($item->message) }}`
                                            };
                                            openModal = true;
                                            openDropdown = false;
                                        "
                                        class="w-full px-4 py-2 text-xs text-gray-700 hover:bg-gray-100 flex items-center space-x-2">
                                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <span>Detail</span>
                                    </button>

                                    {{-- Opsi Hapus (Icon Tong Sampah) --}}
                                    <form action="{{ route('admin.messages.destroy', $item->id) }}" method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus pesan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="w-full px-4 py-2 text-xs text-red-600 hover:bg-red-50 flex items-center space-x-2">
                                            <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-8 text-gray-400">Belum ada pesan masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINASI --}}
        <div class="mt-6">
            {{ $messages->links() }}
        </div>

        {{-- MODAL POPUP DETAIL PESAN --}}
        <div x-show="openModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" x-cloak>
            <div @click.outside="openModal = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-4">

                <div class="flex justify-between items-center border-b pb-3">
                    <h3 class="text-lg font-bold text-gray-900">Detail Pesan Masuk</h3>
                    <button @click="openModal = false" class="text-gray-400 hover:text-black focus:outline-none">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="space-y-3 text-sm">
                    <div>
                        <span class="text-xs text-gray-400 uppercase font-semibold">Pengirim</span>
                        <p class="font-bold text-gray-800" x-text="selectedMessage.name"></p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <span class="text-xs text-gray-400 uppercase font-semibold">Email</span>
                            <p class="text-gray-700" x-text="selectedMessage.email"></p>
                        </div>
                        <div>
                            <span class="text-xs text-gray-400 uppercase font-semibold">Waktu Kirim</span>
                            <p class="text-gray-700" x-text="selectedMessage.date"></p>
                        </div>
                    </div>

                    <div>
                        <span class="text-xs text-gray-400 uppercase font-semibold">Subjek</span>
                        <p class="text-gray-800 font-medium" x-text="selectedMessage.subject"></p>
                    </div>

                    <div>
                        <span class="text-xs text-gray-400 uppercase font-semibold">Isi Pesan</span>
                        <div class="mt-1 p-3 bg-gray-50 rounded-xl border text-gray-700 whitespace-pre-line leading-relaxed"
                            x-text="selectedMessage.message">
                        </div>
                    </div>
                </div>

                <div class="text-right pt-3 border-t">
                    <button @click="openModal = false"
                        class="px-5 py-2 bg-black text-white text-xs font-bold rounded-xl hover:bg-gray-800 transition">
                        Tutup
                    </button>
                </div>
            </div>
        </div>

    </div>
@endsection
