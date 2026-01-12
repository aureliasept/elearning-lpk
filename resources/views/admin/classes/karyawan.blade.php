@extends('admin.layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-white tracking-wide uppercase">KELAS KARYAWAN</h1>
                <p class="mt-1 text-sm text-gray-400">Data siswa program karyawan</p>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 sm:items-center sm:justify-end">
                <form method="GET" action="{{ route('admin.classes.karyawan') }}" class="flex items-center gap-2">
                    <label class="text-xs font-bold uppercase text-gray-400">Periode Pelatihan</label>
                    <select name="year" onchange="this.form.submit()" class="bg-[#0b1221] border border-[#1e293b] text-white rounded-lg px-3 py-2 text-sm focus:ring-[#d4af37] focus:border-[#d4af37]">
                        <option value="">Semua</option>
                        @foreach($years as $year)
                            <option value="{{ $year->id }}" {{ (string) $selectedYearId === (string) $year->id ? 'selected' : '' }}>
                                {{ $year->name }}{{ $year->is_active ? ' (Aktif)' : '' }}
                            </option>
                        @endforeach
                    </select>
                </form>

                <a href="{{ route('admin.students.create', ['type' => 'karyawan', 'year' => $selectedYearId]) }}" class="bg-[#d4af37] hover:bg-[#b8962e] text-[#0b1221] font-bold py-2 px-6 rounded-lg shadow-lg text-sm transition flex items-center justify-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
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
                            <th class="px-4 py-4 font-bold">Nama</th>
                            <th class="px-4 py-4 font-bold">Email</th>
                            <th class="px-4 py-4 font-bold">Jenis Kelamin</th>
                            <th class="px-4 py-4 font-bold">No Telepon</th>
                            <th class="px-4 py-4 font-bold">Kelas</th>
                            <th class="px-4 py-4 font-bold">Periode</th>
                            <th class="px-4 py-4 font-bold">Tanggal Masuk</th>
                            <th class="px-4 py-4 font-bold">TTL</th>
                            <th class="px-4 py-4 font-bold text-right"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#1e293b] text-gray-300 text-sm">
                        @forelse($students as $student)
                        <tr class="hover:bg-[#1e293b]/50 transition duration-150">
                            <td class="px-4 py-4 font-medium text-white">{{ $student->user->name ?? '-' }}</td>
                            <td class="px-4 py-4 text-gray-400">{{ $student->user->email ?? '-' }}</td>
                            <td class="px-4 py-4 text-gray-400">{{ $student->gender ?? '-' }}</td>
                            <td class="px-4 py-4 text-gray-400">{{ $student->phone ?? '-' }}</td>
                            <td class="px-4 py-4 text-gray-400">{{ $student->classroom ?? '-' }}</td>
                            <td class="px-4 py-4 text-gray-400">{{ $student->academicYear->name ?? '-' }}</td>
                            <td class="px-4 py-4 text-gray-400">{{ $student->entry_date ? $student->entry_date->format('d/m/Y') : '-' }}</td>
                            <td class="px-4 py-4 text-gray-400">
                                @php
                                    $ttl = '-';
                                    if (($student->birth_place ?? null) && ($student->birth_date ?? null)) {
                                        $ttl = $student->birth_place . ', ' . optional($student->birth_date)->format('d/m/Y');
                                    }
                                @endphp
                                {{ $ttl }}
                            </td>

                            <td class="px-4 py-4 text-right">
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
                            <td colspan="9" class="px-4 py-8 text-center text-gray-500 italic">Belum ada siswa di kelas karyawan.</td>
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