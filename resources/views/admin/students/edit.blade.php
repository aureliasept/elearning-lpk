@extends('admin.layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-white tracking-wide uppercase">EDIT SISWA</h1>
        <p class="mt-1 text-sm text-gray-400">Perbarui data siswa {{ $student->user->name }}</p>
    </div>

    <div class="bg-[#0f172a] border border-[#1e293b] rounded-xl p-8 shadow-xl">
        <form action="{{ route('admin.students.update', $student->id) }}" method="POST">
            @csrf
            @method('PUT')

            @if ($errors->any())
                <div class="bg-red-900/30 border border-red-600 text-red-300 p-4 rounded-lg mb-6">
                    <div class="font-bold mb-1">Terjadi kesalahan:</div>
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <h3 class="text-[#d4af37] text-sm font-bold uppercase mb-4 border-b border-[#1e293b] pb-2">Informasi Akun</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-gray-300 text-xs font-bold uppercase mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $student->user->name) }}" required
                        class="w-full bg-[#0b1221] border border-[#1e293b] text-white rounded-lg px-4 py-3 focus:ring-[#d4af37] focus:border-[#d4af37]">
                </div>

                <div>
                    <label class="block text-gray-300 text-xs font-bold uppercase mb-2">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $student->user->email) }}" required
                        class="w-full bg-[#0b1221] border border-[#1e293b] text-white rounded-lg px-4 py-3 focus:ring-[#d4af37] focus:border-[#d4af37]">
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-gray-300 text-xs font-bold uppercase mb-2">Password Baru</label>
                <input type="text" name="password" placeholder="Kosongkan jika tidak ingin mengubah password" 
                    class="w-full bg-[#0b1221] border border-[#1e293b] text-gray-400 rounded-lg px-4 py-3 focus:ring-[#d4af37] focus:border-[#d4af37]">
            </div>

            <h3 class="text-[#d4af37] text-sm font-bold uppercase mb-4 border-b border-[#1e293b] pb-2 mt-8">Biodata & Akademik</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-gray-300 text-xs font-bold uppercase mb-2">Periode Pelatihan <span class="text-red-500">*</span></label>
                    <select name="academic_year_id" class="w-full bg-[#0b1221] border border-[#1e293b] text-white rounded-lg px-4 py-3 focus:ring-[#d4af37] focus:border-[#d4af37]">
                        <option value="">Pilih Periode</option>
                        @foreach($years as $year)
                            <option value="{{ $year->id }}" {{ (string) old('academic_year_id', $student->academic_year_id) === (string) $year->id ? 'selected' : '' }}>
                                {{ $year->name }}{{ $year->is_active ? ' (Aktif)' : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('academic_year_id')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-gray-300 text-xs font-bold uppercase mb-2">Tanggal Masuk</label>
                    <input type="date" name="entry_date" value="{{ old('entry_date', $student->entry_date ? $student->entry_date->format('Y-m-d') : '') }}"
                        class="w-full bg-[#0b1221] border border-[#1e293b] text-white rounded-lg px-4 py-3 focus:ring-[#d4af37] focus:border-[#d4af37]">
                    @error('entry_date')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-gray-300 text-xs font-bold uppercase mb-2">Kelas <span class="text-red-500">*</span></label>
                    <select name="classroom" required class="w-full bg-[#0b1221] border border-[#1e293b] text-white rounded-lg px-4 py-3 focus:ring-[#d4af37] focus:border-[#d4af37]">
                        <option value="">Pilih Kelas</option>
                        <option value="Reguler" {{ old('classroom', $student->classroom) === 'Reguler' ? 'selected' : '' }}>Kelas Reguler</option>
                        <option value="Karyawan" {{ old('classroom', $student->classroom) === 'Karyawan' ? 'selected' : '' }}>Kelas Karyawan</option>
                        @if(old('classroom', $student->classroom) && !in_array(old('classroom', $student->classroom), ['Reguler','Karyawan']))
                            <option value="{{ old('classroom', $student->classroom) }}" selected>{{ old('classroom', $student->classroom) }}</option>
                        @endif
                    </select>
                </div>

                <div>
                    <label class="block text-gray-300 text-xs font-bold uppercase mb-2">Tipe Kelas <span class="text-red-500">*</span></label>
                    <select name="type" class="w-full bg-[#0b1221] border border-[#1e293b] text-white rounded-lg px-4 py-3 focus:ring-[#d4af37] focus:border-[#d4af37]">
                        <option value="reguler" {{ $student->type == 'reguler' ? 'selected' : '' }}>Reguler</option>
                        <option value="karyawan" {{ $student->type == 'karyawan' ? 'selected' : '' }}>Karyawan</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-gray-300 text-xs font-bold uppercase mb-2">Jenis Kelamin</label>
                    <select name="gender" class="w-full bg-[#0b1221] border border-[#1e293b] text-white rounded-lg px-4 py-3 focus:ring-[#d4af37] focus:border-[#d4af37]">
                        <option value="" {{ old('gender', $student->gender) === null ? 'selected' : '' }}>-</option>
                        <option value="L" {{ old('gender', $student->gender) === 'L' || old('gender', $student->gender) === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('gender', $student->gender) === 'P' || old('gender', $student->gender) === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-300 text-xs font-bold uppercase mb-2">No Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone', $student->phone) }}"
                        class="w-full bg-[#0b1221] border border-[#1e293b] text-white rounded-lg px-4 py-3 focus:ring-[#d4af37] focus:border-[#d4af37]">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-gray-300 text-xs font-bold uppercase mb-2">Tempat Lahir</label>
                    <input type="text" name="birth_place" value="{{ old('birth_place', $student->birth_place) }}"
                        class="w-full bg-[#0b1221] border border-[#1e293b] text-white rounded-lg px-4 py-3 focus:ring-[#d4af37] focus:border-[#d4af37]">
                </div>
                <div>
                    <label class="block text-gray-300 text-xs font-bold uppercase mb-2">Tanggal Lahir</label>
                    <input type="date" name="birth_date" value="{{ old('birth_date', $student->birth_date ? $student->birth_date->format('Y-m-d') : '') }}"
                        class="w-full bg-[#0b1221] border border-[#1e293b] text-white rounded-lg px-4 py-3 focus:ring-[#d4af37] focus:border-[#d4af37]">
                </div>
            </div>

            <div class="mb-8">
                <label class="block text-gray-300 text-xs font-bold uppercase mb-2">Alamat Lengkap</label>
                <textarea name="address" rows="3"
                    class="w-full bg-[#0b1221] border border-[#1e293b] text-white rounded-lg px-4 py-3 focus:ring-[#d4af37] focus:border-[#d4af37]">{{ old('address', $student->address) }}</textarea>
            </div>

            <div class="flex justify-end gap-4 border-t border-[#1e293b] pt-6">
                <a href="{{ route('admin.classes.' . $student->type, ['year' => $student->academic_year_id]) }}" class="px-6 py-2 rounded-lg border border-[#1e293b] text-gray-400 hover:text-white hover:bg-[#1e293b] transition text-sm font-bold">
                    BATAL
                </a>
                <button type="submit" class="px-8 py-2 rounded-lg bg-[#d4af37] hover:bg-[#b8962e] text-[#0b1221] font-bold shadow-lg transition text-sm">
                    UPDATE DATA
                </button>
            </div>
        </form>
    </div>
</div>
@endsection