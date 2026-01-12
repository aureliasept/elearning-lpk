@extends('admin.layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-white tracking-wide uppercase">EDIT PERIODE</h1>
        <p class="mt-1 text-sm text-gray-400">Perbarui periode {{ $year->name }}</p>
    </div>

    <div class="bg-[#0f172a] border border-[#1e293b] rounded-xl p-8 shadow-xl">
        <form action="{{ route('admin.academic_years.update', $year->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <label class="block text-[#d4af37] text-xs font-bold uppercase mb-2">Nama Periode</label>
                <input type="text" name="name" value="{{ old('name', $year->name) }}" required
                    class="w-full bg-[#0b1221] border border-[#1e293b] text-white rounded-lg px-4 py-3 focus:ring-[#d4af37] focus:border-[#d4af37]">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-[#d4af37] text-xs font-bold uppercase mb-2">Tanggal Mulai</label>
                    <input type="date" name="start_date" value="{{ old('start_date', $year->start_date?->format('Y-m-d')) }}" required
                        class="w-full bg-[#0b1221] border border-[#1e293b] text-white rounded-lg px-4 py-3 focus:ring-[#d4af37] focus:border-[#d4af37]">
                </div>
                <div>
                    <label class="block text-[#d4af37] text-xs font-bold uppercase mb-2">Tanggal Selesai</label>
                    <input type="date" name="end_date" value="{{ old('end_date', $year->end_date?->format('Y-m-d')) }}" required
                        class="w-full bg-[#0b1221] border border-[#1e293b] text-white rounded-lg px-4 py-3 focus:ring-[#d4af37] focus:border-[#d4af37]">
                </div>
            </div>

            <div class="mb-8">
                <label class="inline-flex items-center gap-2 text-gray-300 text-sm">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $year->is_active ? 1 : 0) ? 'checked' : '' }} class="accent-[#d4af37]">
                    <span>Jadikan periode ini aktif</span>
                </label>
            </div>

            <div class="flex justify-end gap-4 border-t border-[#1e293b] pt-6">
                <a href="{{ route('admin.academic_years.index') }}" class="px-6 py-2 rounded-lg border border-[#1e293b] text-gray-400 hover:text-white hover:bg-[#1e293b] transition text-sm font-bold">
                    BATAL
                </a>
                <button type="submit" class="px-8 py-2 rounded-lg bg-[#d4af37] hover:bg-[#b8962e] text-[#0b1221] font-bold shadow-lg transition text-sm">
                    UPDATE
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
