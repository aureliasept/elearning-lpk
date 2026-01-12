@extends('admin.layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-white tracking-wide uppercase">INSTRUKTUR</h1>
                <p class="mt-1 text-sm text-gray-400">Kelola data pengajar aktif</p>
            </div>
            <a href="{{ route('admin.instructors.create') }}" class="bg-[#d4af37] hover:bg-[#b8962e] text-[#0b1221] font-bold py-2 px-6 rounded-lg shadow-lg text-sm transition flex items-center">
                TAMBAH
            </a>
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
                            <th class="px-6 py-4 font-bold">Nama</th>
                            <th class="px-6 py-4 font-bold">Jabatan</th>
                            <th class="px-6 py-4 font-bold">TTL</th>
                            <th class="px-6 py-4 font-bold">Email</th>
                            <th class="px-6 py-4 font-bold text-right"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#1e293b] text-gray-300 text-sm">
                        @forelse($instructors as $instructor)
                        <tr class="hover:bg-[#1e293b]/50 transition duration-150">
                            <td class="px-6 py-4 font-medium text-white">{{ $instructor->name }}</td>
                            <td class="px-6 py-4 text-gray-400">
                                {{ $instructor->teacher->position ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-gray-400">
                                @php
                                    $teacher = $instructor->teacher;
                                    $ttl = '-';
                                    if (($teacher->birth_place ?? null) && ($teacher->birth_date ?? null)) {
                                        $ttl = $teacher->birth_place . ', ' . optional($teacher->birth_date)->format('d/m/Y');
                                    }
                                @endphp
                                {{ $ttl }}
                            </td>
                            <td class="px-6 py-4 text-gray-400">{{ $instructor->email }}</td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end space-x-3">
                                    <a href="{{ route('admin.instructors.edit', $instructor->id) }}" class="text-gray-400 hover:text-[#d4af37] transition">Edit</a>
                                    
                                    <form action="{{ route('admin.instructors.destroy', $instructor->id) }}" method="POST" onsubmit="return confirm('Yakin hapus instruktur ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-400 hover:text-red-300 transition">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500 italic">Belum ada data.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="bg-[#0b1221] px-6 py-4 border-t border-[#1e293b]">
                {{ $instructors->links() }}
            </div>
        </div>
    </div>
@endsection