@extends('admin.layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-white tracking-wide uppercase">PERIODE PELATIHAN</h1>
                <p class="mt-1 text-sm text-gray-400">Kelola tahun ajaran/periode pelatihan</p>
            </div>

            <a href="{{ route('admin.academic_years.create') }}" class="bg-[#d4af37] hover:bg-[#b8962e] text-[#0b1221] font-bold py-2 px-6 rounded-lg shadow-lg text-sm transition flex items-center">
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
                            <th class="px-6 py-4 font-bold">Mulai</th>
                            <th class="px-6 py-4 font-bold">Selesai</th>
                            <th class="px-6 py-4 font-bold">Status</th>
                            <th class="px-6 py-4 font-bold text-right"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#1e293b] text-gray-300 text-sm">
                        @forelse($years as $year)
                            <tr class="hover:bg-[#1e293b]/50 transition duration-150">
                                <td class="px-6 py-4 font-medium text-white">{{ $year->name }}</td>
                                <td class="px-6 py-4 text-gray-400">{{ $year->start_date?->format('d/m/Y') }}</td>
                                <td class="px-6 py-4 text-gray-400">{{ $year->end_date?->format('d/m/Y') }}</td>
                                <td class="px-6 py-4">
                                    @if($year->is_active)
                                        <span class="inline-flex items-center px-2 py-1 rounded-md text-xs font-bold bg-[#d4af37]/20 text-[#d4af37] border border-[#d4af37]/30">AKTIF</span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-1 rounded-md text-xs font-bold bg-[#1e293b] text-gray-300 border border-[#334155]">NONAKTIF</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end space-x-3">
                                        @if(!$year->is_active)
                                            <form action="{{ route('admin.academic_years.set_active', $year->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="text-[#d4af37] hover:text-[#b8962e] transition">Jadikan Aktif</button>
                                            </form>
                                        @endif

                                        <a href="{{ route('admin.academic_years.edit', $year->id) }}" class="text-gray-400 hover:text-[#d4af37] transition">Edit</a>

                                        <form action="{{ route('admin.academic_years.destroy', $year->id) }}" method="POST" onsubmit="return confirm('Yakin hapus periode ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-400 hover:text-red-300 transition">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500 italic">Belum ada periode.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="bg-[#0b1221] px-6 py-4 border-t border-[#1e293b]">
                {{ $years->links() }}
            </div>
        </div>
    </div>
@endsection
