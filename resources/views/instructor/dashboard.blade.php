@extends('instructor.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-white tracking-wide uppercase">DASHBOARD INSTRUKTUR</h1>
        <p class="mt-1 text-sm text-gray-400">Kelola kelas yang Anda ampu.</p>
    </div>

    @if(session('success'))
        <div class="bg-green-900/40 border border-green-700 text-green-200 px-5 py-4 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-[#0f172a] border border-[#1e293b] rounded-2xl p-6 shadow-xl mb-8">
        <div class="text-xs font-bold uppercase tracking-widest text-[#d4af37]">Selamat Datang</div>
        <div class="text-lg font-extrabold text-white mt-1">{{ $user->name }}</div>
        <div class="text-sm text-gray-400 mt-2">Pilih kelas untuk mengelola Gudang Materi (Modul) dan Papan Instruksi (Bab).</div>
    </div>

    @if(($courses ?? collect())->count() === 0)
        <div class="bg-[#0f172a] border border-[#1e293b] rounded-2xl p-8 shadow-xl">
            <div class="text-sm text-gray-300 font-bold">Belum ada kelas yang terhubung ke instruktur ini.</div>
            <div class="text-xs text-gray-500 mt-2">Pastikan data course sudah memiliki kolom teacher_id/instruktur_id sesuai akun instruktur.</div>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($courses as $course)
                <div class="bg-[#0f172a] border border-[#1e293b] rounded-2xl p-6 shadow-xl">
                    <div class="text-[10px] text-[#d4af37] font-bold uppercase tracking-wider">Kelas</div>
                    <div class="text-lg font-extrabold text-white mt-1">
                        {{ $course->title ?? $course->name ?? '-' }}
                    </div>
                    <div class="text-sm text-gray-400 mt-2 line-clamp-3">
                        {{ $course->description ?? 'Tidak ada deskripsi.' }}
                    </div>

                    <div class="mt-6 flex justify-end">
                        <a href="{{ route('instructor.courses.show', $course->id) }}"
                           class="px-5 py-2 rounded-lg bg-[#d4af37] hover:bg-[#b8962e] text-[#0b1221] font-bold shadow-lg transition text-sm uppercase tracking-wider">
                            Kelola Kelas
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection