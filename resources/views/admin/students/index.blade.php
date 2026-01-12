@extends('admin.layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-white tracking-wide uppercase">{{ strtoupper($title) }}</h1>
                <p class="mt-1 text-sm text-gray-400">Data siswa aktif kategori {{ $type }}</p>
            </div>
            
            <div class="flex gap-4">
                <select class="bg-[#0b1221] border border-[#1e293b] text-white text-sm rounded-lg px-3 py-2 focus:ring-[#d4af37]">
                    <option>Periode 2025/2026</option>
                    <option>Periode 2024/2025</option>
                </select>
                <a href="{{ route('admin.students.create') }}" class="bg-[#d4af37] hover:bg-[#b8962e] text-[#0b1221] font-bold py-2 px-6 rounded-lg shadow-lg text-sm transition flex items-center">
                    TAMBAH SISWA
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-900/50 border border-green-600 text-green-300 p-4 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-[#0f172a] border border-[#1e293b] rounded-xl overflow-hidden shadow-xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#0b1221] text-[#d4af37] border-b border-[#1e293b] text-xs uppercase tracking-wider">
                            <th class="px-6 py-4 font-bold">Nama Siswa</th>
                            <th class="px-6 py-4 font-bold">Kontak</th>
                            <th class="px-6 py-4 font-bold text-center">Kelas</th>
                            <th class="px-6 py-4 font-bold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#1e293b] text-gray-300 text-sm">
                        @forelse($students as $student)
                        <tr class="hover:bg-[#1e293b]/50 transition duration-150">
                            <td class="px-6 py-4 font-medium text-white">
                                {{ $student->user->name ?? 'User Unknown' }} <br>
                                <span class="text-xs text-gray-500">{{ $student->user->email ?? '' }}</span>
                            </td>
                            <td class="px-6 py-4 text-gray-400">{{ $student->phone ?? '-' }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-2 py-1 bg-[#1e293b] text-[#d4af37] border border-[#d4af37]/30 rounded text-xs font-bold capitalize">
                                    {{ $student->division }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end space-x-3">
                                    <a href="{{ route('admin.students.edit', $student->id) }}" class="text-gray-400 hover:text-[#d4af37] transition">Edit</a>
                                    
                                    <form action="{{ route('admin.students.destroy', $student->id) }}" method="POST" onsubmit="return confirm('Yakin hapus siswa ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-400 hover:text-red-300 transition">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-gray-500 italic">Belum ada siswa di kelas ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="bg-[#0b1221] px-6 py-4 border-t border-[#1e293b]">
                {{ $students->withQueryString()->links() }}
            </div>
        </div>
    </div>
@endsection