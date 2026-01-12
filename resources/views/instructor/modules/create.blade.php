@extends('instructor.layouts.app')

@section('title', isset($module) ? 'Edit Modul' : 'Tambah Modul')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-white tracking-wide uppercase">
            {{ isset($module) ? 'EDIT MODUL' : 'TAMBAH MODUL' }}
        </h1>
        <p class="mt-1 text-sm text-gray-400">Upload 1 file master (PDF/Word) untuk kelas.</p>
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
        <form action="{{ isset($module) ? route('instructor.modules.update', $module->id) : route('instructor.modules.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @if(isset($module))
                @method('PUT')
            @endif

            <input type="hidden" name="course_id" value="{{ old('course_id', $course->id ?? ($module->course_id ?? null)) }}">

            <div>
                <label class="block text-[#d4af37] text-xs font-bold uppercase mb-2">Judul Modul <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $module->title ?? '') }}" required
                       class="w-full bg-[#0b1221] border border-[#1e293b] text-white rounded-lg px-4 py-3 focus:ring-[#d4af37] focus:border-[#d4af37]">
            </div>

            <div>
                <label class="block text-[#d4af37] text-xs font-bold uppercase mb-2">Deskripsi</label>
                <textarea name="description" rows="3"
                          class="w-full bg-[#0b1221] border border-[#1e293b] text-white rounded-lg px-4 py-3 focus:ring-[#d4af37] focus:border-[#d4af37]">{{ old('description', $module->description ?? '') }}</textarea>
            </div>

            <div>
                <label class="block text-[#d4af37] text-xs font-bold uppercase mb-2">File Modul (PDF/DOC/DOCX)</label>
                <input type="file" name="file" accept=".pdf,.doc,.docx"
                       class="w-full bg-[#0b1221] border border-[#1e293b] text-gray-200 rounded-lg px-4 py-3">
                @if(isset($module) && !empty($module->file_path))
                    <div class="text-xs text-gray-400 mt-2">
                        File saat ini:
                        <a href="{{ asset('storage/' . $module->file_path) }}" class="text-[#d4af37] underline" target="_blank">Download</a>
                    </div>
                @endif
                <div class="text-xs text-gray-500 mt-2">Maks 10MB. Jika kosong saat edit, file tidak berubah.</div>
            </div>

            <div class="flex justify-end gap-4 border-t border-[#1e293b] pt-6">
                @php
                    $backCourseId = old('course_id', $course->id ?? ($module->course_id ?? null));
                @endphp
                <a href="{{ $backCourseId ? route('instructor.courses.show', $backCourseId) : route('instructor.dashboard') }}"
                   class="px-6 py-2 rounded-lg border border-[#1e293b] text-gray-400 hover:text-white hover:bg-[#1e293b] transition text-sm font-bold">
                    BATAL
                </a>
                <button type="submit" class="px-8 py-2 rounded-lg bg-[#d4af37] hover:bg-[#b8962e] text-[#0b1221] font-bold shadow-lg transition text-sm">
                    {{ isset($module) ? 'SIMPAN PERUBAHAN' : 'SIMPAN MODUL' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
