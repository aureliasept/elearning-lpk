@extends('admin.layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-white tracking-wide uppercase">TAMBAH INSTRUKTUR</h1>
        <p class="mt-1 text-sm text-gray-400">Daftarkan pengajar baru ke dalam sistem.</p>
    </div>

    <div class="bg-[#0f172a] border border-[#1e293b] rounded-xl p-8 shadow-xl">
        <form action="{{ route('admin.instructors.store') }}" method="POST">
            @csrf
            
            <div class="mb-6">
                <label class="block text-[#d4af37] text-xs font-bold uppercase mb-2">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Budi Santoso"
                    class="w-full bg-[#0b1221] border border-[#1e293b] text-white rounded-lg px-4 py-3 focus:ring-[#d4af37] focus:border-[#d4af37] placeholder-gray-600">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-[#d4af37] text-xs font-bold uppercase mb-2">Tempat Lahir</label>
                    <input type="text" name="birth_place" value="{{ old('birth_place') }}" placeholder="Contoh: Bandung"
                        class="w-full bg-[#0b1221] border border-[#1e293b] text-white rounded-lg px-4 py-3 focus:ring-[#d4af37] focus:border-[#d4af37] placeholder-gray-600">
                </div>
                <div>
                    <label class="block text-[#d4af37] text-xs font-bold uppercase mb-2">Tanggal Lahir</label>
                    <input type="date" name="birth_date" value="{{ old('birth_date') }}"
                        class="w-full bg-[#0b1221] border border-[#1e293b] text-white rounded-lg px-4 py-3 focus:ring-[#d4af37] focus:border-[#d4af37] placeholder-gray-600">
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-[#d4af37] text-xs font-bold uppercase mb-2">Mengajar</label>
                <div class="flex gap-6 items-center">
                    <label class="inline-flex items-center gap-2 text-gray-300 text-sm">
                        <input type="checkbox" name="is_reguler" value="1" {{ old('is_reguler') ? 'checked' : '' }} class="accent-[#d4af37]">
                        <span>Reguler</span>
                    </label>
                    <label class="inline-flex items-center gap-2 text-gray-300 text-sm">
                        <input type="checkbox" name="is_karyawan" value="1" {{ old('is_karyawan') ? 'checked' : '' }} class="accent-[#d4af37]">
                        <span>Karyawan</span>
                    </label>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-[#d4af37] text-xs font-bold uppercase mb-2">Alamat Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="email@contoh.com"
                    class="w-full bg-[#0b1221] border border-[#1e293b] text-white rounded-lg px-4 py-3 focus:ring-[#d4af37] focus:border-[#d4af37] placeholder-gray-600">
            </div>

            <div class="mb-6">
                <label class="block text-[#d4af37] text-xs font-bold uppercase mb-2">Password</label>
                <input type="password" name="password" required
                    class="w-full bg-[#0b1221] border border-[#1e293b] text-white rounded-lg px-4 py-3 focus:ring-[#d4af37] focus:border-[#d4af37]">
            </div>

            <div class="mb-8">
                <label class="block text-[#d4af37] text-xs font-bold uppercase mb-2">Jabatan</label>
                <input type="text" name="position" value="{{ old('position') }}" placeholder="Contoh: Head Instructor"
                    class="w-full bg-[#0b1221] border border-[#1e293b] text-white rounded-lg px-4 py-3 focus:ring-[#d4af37] focus:border-[#d4af37] placeholder-gray-600">
            </div>

            <div class="flex justify-end gap-4 border-t border-[#1e293b] pt-6">
                <a href="{{ route('admin.instructors.index') }}" class="px-6 py-2 rounded-lg border border-[#1e293b] text-gray-400 hover:text-white hover:bg-[#1e293b] transition text-sm font-bold">
                    BATAL
                </a>
                <button type="submit" class="px-8 py-2 rounded-lg bg-[#d4af37] hover:bg-[#b8962e] text-[#0b1221] font-bold shadow-lg transition text-sm">
                    SIMPAN DATA
                </button>
            </div>
        </form>
    </div>
</div>
@endsection