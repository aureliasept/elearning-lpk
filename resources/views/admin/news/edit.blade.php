@extends('admin.layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-white tracking-wide uppercase">EDIT BERITA</h1>
        <p class="mt-1 text-sm text-gray-400">Perbarui konten berita.</p>
    </div>

    <div class="bg-[#0f172a] border border-[#1e293b] rounded-xl p-8 shadow-xl">
        <form action="{{ route('admin.news.update', $news->id) }}" method="POST" enctype="multipart/form-data">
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

            <div class="mb-6">
                <label class="block text-[#d4af37] text-xs font-bold uppercase mb-2">Judul Berita</label>
                <input type="text" name="title" value="{{ old('title', $news->title) }}" required
                    class="w-full bg-[#0b1221] border border-[#1e293b] text-white rounded-lg px-4 py-3 focus:ring-[#d4af37] focus:border-[#d4af37] placeholder-gray-600">
            </div>

            <div class="mb-6">
                <label class="block text-[#d4af37] text-xs font-bold uppercase mb-2">Gambar Saat Ini</label>
                @if($news->image)
                    <img src="{{ $news->image_url }}" alt="{{ $news->title }}" class="h-28 rounded-lg border border-[#1e293b] mb-4">
                @else
                    <p class="text-sm text-gray-400">Tidak ada gambar.</p>
                @endif

                <label class="block text-[#d4af37] text-xs font-bold uppercase mb-2 mt-4">Ganti Gambar (JPG/PNG)</label>
                <input type="file" name="image" accept="image/png,image/jpeg"
                    class="w-full bg-[#0b1221] border border-[#1e293b] text-gray-300 rounded-lg px-4 py-3 focus:ring-[#d4af37] focus:border-[#d4af37] file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:bg-[#d4af37] file:text-[#0b1221] file:font-bold hover:file:bg-[#b8962e]">
            </div>

            <div class="mb-6">
                <label class="block text-[#d4af37] text-xs font-bold uppercase mb-2">Isi Berita</label>
                <textarea name="content" rows="10" required
                    class="w-full bg-[#0b1221] border border-[#1e293b] text-white rounded-lg px-4 py-3 focus:ring-[#d4af37] focus:border-[#d4af37] placeholder-gray-600">{{ old('content', $news->content) }}</textarea>
            </div>

            <div class="mb-8">
                <label class="block text-[#d4af37] text-xs font-bold uppercase mb-2">Status</label>
                <select name="status" class="w-full bg-[#0b1221] border border-[#1e293b] text-white rounded-lg px-4 py-3 focus:ring-[#d4af37] focus:border-[#d4af37]">
                    <option value="draft" {{ old('status', $news->status ?? 'draft') === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="publish" {{ old('status', $news->status ?? 'draft') === 'publish' ? 'selected' : '' }}>Publish</option>
                </select>
            </div>

            <div class="flex justify-end gap-4 border-t border-[#1e293b] pt-6">
                <a href="{{ route('admin.news.index') }}" class="px-6 py-2 rounded-lg border border-[#1e293b] text-gray-400 hover:text-white transition text-sm font-bold">BATAL</a>
                <button type="submit" class="px-8 py-2 rounded-lg bg-[#d4af37] hover:bg-[#b8962e] text-[#0b1221] font-bold shadow-lg transition text-sm">SIMPAN PERUBAHAN</button>
            </div>
        </form>
    </div>
</div>
@endsection