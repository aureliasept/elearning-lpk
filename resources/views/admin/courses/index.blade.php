@extends('admin.layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-white tracking-wide uppercase">KELAS / KURSUS</h1>
                <p class="mt-1 text-sm text-gray-400">Manajemen kelas pembelajaran</p>
            </div>
            <a href="{{ route('admin.courses.create') }}" class="bg-[#d4af37] hover:bg-[#b8962e] text-[#0b1221] font-bold py-2 px-6 rounded-lg shadow-lg text-sm transition flex items-center">
                TAMBAH
            </a>
        </div>

        <div class="bg-[#0f172a] border border-[#1e293b] rounded-xl overflow-hidden shadow-xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#0b1221] text-[#d4af37] border-b border-[#1e293b] text-xs uppercase tracking-wider">
                            <th class="px-6 py-4 font-bold">Judul Kelas</th>
                            <th class="px-6 py-4 font-bold">Instruktur</th>
                            <th class="px-6 py-4 font-bold text-center">Modul</th>
                            <th class="px-6 py-4 font-bold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#1e293b] text-gray-300 text-sm">
                        @forelse($courses ?? [] as $course)
                        <tr class="hover:bg-[#1e293b]/50 transition duration-150">
                            <td class="px-6 py-4 font-medium text-white">{{ $course->title }}</td>
                            <td class="px-6 py-4 text-gray-400">{{ $course->teacher->user->name ?? '-' }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-2 py-1 bg-[#1e293b] text-[#d4af37] border border-[#d4af37]/30 rounded text-xs font-bold">
                                    {{ $course->modules_count ?? 0 }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="#" class="text-gray-400 hover:text-white mr-3 transition">Edit</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-gray-500 italic">Belum ada kelas.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection