@extends('instructor.layouts.app')

@section('title', 'Kelola Kelas')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" x-data="{ tab: 'modules' }">
    <div class="mb-8">
        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
            <div>
                <div class="text-[10px] text-[#d4af37] font-bold uppercase tracking-wider">Detail Kelas</div>
                <h1 class="text-2xl font-extrabold text-white mt-1 uppercase tracking-wide">
                    {{ $course->title ?? $course->name ?? '-' }}
                </h1>
                <p class="text-sm text-gray-400 mt-2">
                    {{ $course->description ?? 'Tidak ada deskripsi.' }}
                </p>
            </div>

            <a href="{{ route('instructor.courses.index') }}"
               class="px-5 py-2 rounded-lg border border-[#1e293b] text-gray-300 hover:text-white hover:bg-[#1e293b] transition text-sm font-bold">
                Kembali
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-900/40 border border-green-700 text-green-200 px-5 py-4 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-[#0f172a] border border-[#1e293b] rounded-2xl shadow-xl overflow-hidden">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 p-6 border-b border-[#1e293b]">
            <div class="flex gap-2">
                <button type="button"
                        @click="tab = 'modules'"
                        :class="tab === 'modules' ? 'bg-[#d4af37] text-[#0b1221]' : 'bg-[#0b1221] text-gray-300 border border-[#1e293b]'"
                        class="px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-wider transition">
                    Gudang Materi (Modul)
                </button>
                <button type="button"
                        @click="tab = 'chapters'"
                        :class="tab === 'chapters' ? 'bg-[#d4af37] text-[#0b1221]' : 'bg-[#0b1221] text-gray-300 border border-[#1e293b]'"
                        class="px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-wider transition">
                    Papan Instruksi (Bab)
                </button>
            </div>

            <div class="flex gap-3">
                <a x-show="tab === 'modules'" x-cloak
                   href="{{ route('instructor.modules.create', ['course_id' => $course->id]) }}"
                   class="px-4 py-2 rounded-lg bg-[#d4af37] hover:bg-[#b8962e] text-[#0b1221] font-bold shadow-lg transition text-xs uppercase tracking-wider">
                    + Tambah Modul
                </a>

                <a x-show="tab === 'chapters'" x-cloak
                   href="{{ route('instructor.chapters.create', ['course_id' => $course->id]) }}"
                   class="px-4 py-2 rounded-lg bg-[#d4af37] hover:bg-[#b8962e] text-[#0b1221] font-bold shadow-lg transition text-xs uppercase tracking-wider">
                    + Tambah Pertemuan
                </a>
            </div>
        </div>

        <div class="p-6" x-show="tab === 'modules'">
            @if(($modules ?? collect())->count() === 0)
                <div class="text-sm text-gray-400">Belum ada modul untuk kelas ini.</div>
            @else
                <div class="space-y-4">
                    @foreach($modules as $module)
                        <div class="bg-[#0b1221] border border-[#1e293b] rounded-xl p-5">
                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                                <div>
                                    <div class="text-[10px] text-[#d4af37] font-bold uppercase tracking-wider">Modul</div>
                                    <div class="text-lg font-extrabold text-white mt-1">{{ $module->title }}</div>
                                    @if(!empty($module->description))
                                        <div class="text-sm text-gray-400 mt-2">{{ $module->description }}</div>
                                    @endif
                                    @if(!empty($module->file_path))
                                        <div class="text-sm mt-3">
                                            <a class="text-[#d4af37] underline" href="{{ asset('storage/' . $module->file_path) }}" target="_blank">Download File</a>
                                        </div>
                                    @endif
                                </div>

                                <div class="flex items-center gap-2">
                                    <a href="{{ route('instructor.modules.edit', $module->id) }}?course_id={{ $course->id }}"
                                       class="px-4 py-2 rounded-lg border border-[#1e293b] text-gray-300 hover:text-white hover:bg-[#1e293b] transition text-xs font-bold uppercase tracking-wider">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('instructor.modules.destroy', $module->id) }}" onsubmit="return confirm('Yakin hapus modul ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-4 py-2 rounded-lg bg-red-700 hover:bg-red-800 text-white transition text-xs font-bold uppercase tracking-wider">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="p-6" x-show="tab === 'chapters'" x-cloak>
            @if(($chapters ?? collect())->count() === 0)
                <div class="text-sm text-gray-400">Belum ada pertemuan/instruksi untuk kelas ini.</div>
            @else
                <div class="space-y-4">
                    @foreach($chapters as $i => $chapter)
                        <div class="bg-[#0b1221] border border-[#1e293b] rounded-xl p-5">
                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                                <div class="flex-1">
                                    <div class="text-[10px] text-[#d4af37] font-bold uppercase tracking-wider">Pertemuan {{ $i + 1 }}</div>
                                    <div class="text-lg font-extrabold text-white mt-1">{{ $chapter->title }}</div>
                                    @if($chapter->module)
                                        <div class="text-xs text-gray-500 mt-1">Modul: {{ $chapter->module->title }}</div>
                                    @endif
                                    <div class="text-sm text-gray-300 mt-3 whitespace-pre-line">{{ $chapter->instruction }}</div>
                                </div>

                                <div class="flex items-center gap-2">
                                    <a href="{{ route('instructor.chapters.edit', $chapter->id) }}?course_id={{ $course->id }}"
                                       class="px-4 py-2 rounded-lg border border-[#1e293b] text-gray-300 hover:text-white hover:bg-[#1e293b] transition text-xs font-bold uppercase tracking-wider">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('instructor.chapters.destroy', $chapter->id) }}" onsubmit="return confirm('Yakin hapus pertemuan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-4 py-2 rounded-lg bg-red-700 hover:bg-red-800 text-white transition text-xs font-bold uppercase tracking-wider">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
