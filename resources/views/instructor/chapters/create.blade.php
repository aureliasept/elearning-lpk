@extends('instructor.layouts.app')

@section('title', isset($chapter) ? 'Edit Pertemuan' : 'Tambah Pertemuan')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-white tracking-wide uppercase">
            {{ isset($chapter) ? 'EDIT PERTEMUAN' : 'TAMBAH PERTEMUAN' }}
        </h1>
        <p class="mt-1 text-sm text-gray-400">Tulis instruksi teks (Papan Pengumuman).</p>
    </div>

    @if ($errors->any())
        <div class="bg-red-900/30 border border-red-700 text-red-200 px-5 py-4 rounded-xl mb-6">
            <div class="font-bold mb-2">Terjadi kesalahan:</div>
            <ul class="list-disc list-inside text-sm space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-[#0f172a] border border-[#1e293b] rounded-2xl p-8 shadow-xl">
        <form action="{{ isset($chapter) ? route('instructor.chapters.update', $chapter->id) : route('instructor.chapters.store') }}" method="POST" class="space-y-6">
            @csrf
            @if(isset($chapter))
                @method('PUT')
            @endif

            <input type="hidden" name="course_id" value="{{ old('course_id', $course->id ?? null) }}">

            <div>
                <label class="block text-[#d4af37] text-xs font-bold uppercase mb-2">Pilih Modul (Referensi) <span class="text-red-500">*</span></label>
                <select name="module_id" required class="w-full bg-[#0b1221] border border-[#1e293b] text-white rounded-lg px-4 py-3 focus:ring-[#d4af37] focus:border-[#d4af37]">
                    <option value="">Pilih Modul</option>
                    @foreach(($modules ?? collect()) as $m)
                        <option value="{{ $m->id }}" {{ (string) old('module_id', $chapter->module_id ?? request('module_id')) === (string) $m->id ? 'selected' : '' }}>
                            {{ $m->title ?? 'Modul #' . $m->id }}
                        </option>
                    @endforeach
                </select>
                <div class="text-xs text-gray-500 mt-2">Bab ini akan terkait ke modul di atas (untuk grouping).</div>
            </div>

            <div>
                <label class="block text-[#d4af37] text-xs font-bold uppercase mb-2">Judul Pertemuan <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $chapter->title ?? '') }}" required
                       class="w-full bg-[#0b1221] border border-[#1e293b] text-white rounded-lg px-4 py-3 focus:ring-[#d4af37] focus:border-[#d4af37]">
            </div>

            <div>
                <label class="block text-[#d4af37] text-xs font-bold uppercase mb-2">Instruksi <span class="text-red-500">*</span></label>
                <textarea name="instruction" rows="7" required
                          class="w-full bg-[#0b1221] border border-[#1e293b] text-white rounded-lg px-4 py-3 focus:ring-[#d4af37] focus:border-[#d4af37]">{{ old('instruction', $chapter->instruction ?? '') }}</textarea>
                <div class="text-xs text-gray-500 mt-2">Contoh: tugas minggu ini, materi yang harus dipelajari, deadline, link tambahan.</div>
            </div>

            <div class="flex justify-end gap-4 border-t border-[#1e293b] pt-6">
                @php
                    $backCourseId = old('course_id', $course->id ?? null);
                @endphp
                <a href="{{ $backCourseId ? route('instructor.courses.show', $backCourseId) : route('instructor.dashboard') }}"
                   class="px-6 py-2 rounded-lg border border-[#1e293b] text-gray-400 hover:text-white hover:bg-[#1e293b] transition text-sm font-bold">
                    BATAL
                </a>
                <button type="submit" class="px-8 py-2 rounded-lg bg-[#d4af37] hover:bg-[#b8962e] text-[#0b1221] font-bold shadow-lg transition text-sm">
                    {{ isset($chapter) ? 'SIMPAN PERUBAHAN' : 'SIMPAN PERTEMUAN' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
