@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
    <div class="space-y-4 sm:space-y-6">

        <!-- WELCOME CARD -->
        <div class="bg-black text-white p-4 sm:p-6 rounded-2xl shadow-sm flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="text-base sm:text-lg font-extrabold uppercase tracking-wide">Selamat Datang, Admin!</h2>
                <p class="text-xs sm:text-sm text-gray-400 mt-1">Kelola konten, berita dan pesan masuk Tasty Food.</p>
            </div>
        </div>

        <!-- CARDS STATISTIK -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
            <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-center">
                <h3 class="text-gray-500 text-[10px] sm:text-xs font-bold uppercase tracking-wider mb-1 sm:mb-2">Total Berita</h3>
                <p class="text-2xl sm:text-3xl font-black text-black">{{ \App\Models\News::count() ?? 0 }}</p>
            </div>

            <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-center">
                <h3 class="text-gray-500 text-[10px] sm:text-xs font-bold uppercase tracking-wider mb-1 sm:mb-2">Total Foto Galeri</h3>
                <p class="text-2xl sm:text-3xl font-black text-black">{{ \App\Models\Gallery::count() ?? 0 }}</p>
            </div>

            <!-- Di tablet (sm), card ke-3 akan mengambil 2 kolom agar seimbang, di desktop kembali ke 1 kolom -->
            <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-center sm:col-span-2 lg:col-span-1">
                <h3 class="text-gray-500 text-[10px] sm:text-xs font-bold uppercase tracking-wider mb-1 sm:mb-2">Pesan Masuk</h3>
                <p class="text-2xl sm:text-3xl font-black text-black">{{ \App\Models\Message::count() ?? 0 }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">

            <!-- QUICK ACTIONS -->
            <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100">
                <h3 class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-gray-500 mb-4">Aksi Cepat</h3>
                <!-- Ubah menjadi flex-col di mobile agar tombol berderet ke bawah dan gampang diklik -->
                <div class="flex flex-col sm:flex-row flex-wrap gap-3">
                    <a href="{{ route('admin.news.create') }}"
                        class="w-full sm:w-auto text-center px-4 py-2.5 bg-black text-white text-xs font-bold rounded-xl hover:bg-gray-800 transition">
                        + Tambah Berita Baru
                    </a>
                    <a href="{{ route('admin.gallery.create') }}"
                        class="w-full sm:w-auto text-center px-4 py-2.5 bg-gray-100 text-black text-xs font-bold rounded-xl hover:bg-gray-200 transition">
                        + Upload Foto Galeri
                    </a>
                </div>
            </div>

            <!-- RECENT NEWS -->
            <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100">
                <h3 class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-gray-500 mb-4">Berita Terbaru</h3>
                <div class="space-y-3 sm:space-y-4">
                    @forelse(\App\Models\News::latest()->take(3)->get() as $item)
                        <div class="flex items-center justify-between border-b border-gray-50 pb-2 sm:pb-3 last:border-0 last:pb-0 gap-2">
                            <div class="flex items-center gap-3 overflow-hidden">
                                <!-- flex-shrink-0 mencegah gambar gepeng di layar kecil -->
                                <img src="{{ Storage::url($item->image) }}"
                                    class="w-10 h-10 sm:w-12 sm:h-12 object-cover rounded-lg bg-gray-100 flex-shrink-0">
                                <div class="overflow-hidden">
                                    <p class="text-xs sm:text-sm font-bold text-black line-clamp-1">{{ $item->title }}</p>
                                    <span class="text-[10px] sm:text-xs text-gray-400 block mt-0.5">{{ $item->created_at->format('d M Y') }}</span>
                                </div>
                            </div>
                            <!-- Styling tambahan untuk tombol edit di mobile -->
                            <a href="{{ route('admin.news.edit', $item->id) }}"
                                class="flex-shrink-0 px-2 py-1 bg-gray-50 rounded-md text-[10px] sm:text-xs font-bold text-gray-500 hover:text-black hover:bg-gray-100 transition">Edit</a>
                        </div>
                    @empty
                        <p class="text-xs text-gray-400 italic">Belum ada berita yang diunggah.</p>
                    @endforelse
                </div>
            </div>

        </div>

    </div>
@endsection