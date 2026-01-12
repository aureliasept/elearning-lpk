@extends('instructor.layouts.app')

@section('title', 'Kelas Saya')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-white tracking-wide uppercase">KELAS SAYA</h1>
        <p class="mt-1 text-sm text-gray-400">Daftar kelas yang Anda ampu.</p>
    </div>

    @if(($courses ?? collect())->count() === 0)
        <div class="bg-[#0f172a] border border-[#1e293b] rounded-2xl p-8 shadow-xl">
            <div class="text-sm text-gray-300 font-bold">Belum ada kelas untuk instruktur ini.</div>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($courses as $course)
                <div class="bg-[#0f172a] border border-[#1e293b] rounded-2xl p-6 shadow-xl">
                    <div class="text-[10px] text-[#d4af37] font-bold uppercase tracking-wider">Kelas</div>
                    <div class="mt-1 text-lg font-extrabold text-white">
                        {{ $course->title ?? $course->name ?? '-' }}
                    </div>
                    <div class="mt-2 text-sm text-gray-400">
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
