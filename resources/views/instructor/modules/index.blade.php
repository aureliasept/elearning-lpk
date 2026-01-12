@extends('instructor.layouts.app')

@section('title', 'Modul')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-white tracking-wide uppercase">DAFTAR MODUL</h1>
        <p class="mt-1 text-sm text-gray-400">Ringkasan modul yang tersedia.</p>
    </div>

    @if(session('success'))
        <div class="bg-green-900/40 border border-green-700 text-green-200 px-5 py-4 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-[#0f172a] border border-[#1e293b] rounded-2xl shadow-xl overflow-hidden">
        <div class="p-6 border-b border-[#1e293b] flex items-center justify-between">
            <div class="text-sm font-bold uppercase tracking-widest text-[#d4af37]">Modul</div>
            <a href="{{ route('instructor.courses.index') }}"
               class="px-4 py-2 rounded-lg border border-[#1e293b] text-gray-300 hover:text-white hover:bg-[#1e293b] transition text-xs font-bold uppercase tracking-wider">
                Kembali ke Kelas
            </a>
        </div>

        <div class="p-6">
            @if(($modules ?? collect())->count() === 0)
                <div class="text-sm text-gray-400">Belum ada modul.</div>
            @else
                <div class="space-y-4">
                    @foreach($modules as $module)
                        <div class="bg-[#0b1221] border border-[#1e293b] rounded-xl p-5">
                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                                <div>
                                    <div class="text-lg font-extrabold text-white">{{ $module->title }}</div>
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
                                    <a href="{{ route('instructor.modules.edit', $module->id) }}"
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
    </div>
</div>
@endsection