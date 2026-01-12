@extends('admin.layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-white tracking-wide uppercase">BERITA & INFO</h1>
            <a href="{{ route('admin.news.create') }}" class="bg-[#d4af37] hover:bg-[#b8962e] text-[#0b1221] font-bold py-2 px-6 rounded-lg shadow-lg text-sm transition flex items-center">
                TULIS BERITA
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
                            <th class="px-6 py-4 font-bold w-1/2">Judul</th>
                            <th class="px-6 py-4 font-bold">Status</th>
                            <th class="px-6 py-4 font-bold">Tanggal</th>
                            <th class="px-6 py-4 font-bold text-right"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#1e293b] text-gray-300 text-sm">
                        @forelse($news as $item)
                        <tr class="hover:bg-[#1e293b]/50 transition duration-150">
                            <td class="px-6 py-4 font-medium text-white">
                                <a href="{{ route('admin.news.show', $item->id) }}" class="hover:text-[#d4af37] transition">
                                    {{ $item->title }}
                                </a>
                            </td>
                            <td class="px-6 py-4">
                                @if(($item->status ?? 'draft') === 'publish')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest" style="background-color: rgba(16,185,129,0.12); border: 1px solid rgba(16,185,129,0.35); color: #6ee7b7;">Publish</span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest" style="background-color: rgba(148,163,184,0.12); border: 1px solid rgba(148,163,184,0.35); color: #cbd5e1;">Draft</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-gray-400">
                                {{ (($item->status ?? 'draft') === 'publish' ? $item->published_at : $item->created_at)?->format('d/m/Y') ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end space-x-3">
                                    <a href="{{ route('admin.news.show', $item->id) }}" class="text-gray-400 hover:text-white transition">Lihat</a>
                                    <a href="{{ route('admin.news.edit', $item->id) }}" class="text-gray-400 hover:text-white transition">Edit</a>
                                    <form action="{{ route('admin.news.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus berita ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-400 hover:text-red-300 transition">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-gray-500 italic">Belum ada berita.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="bg-[#0b1221] px-6 py-4 border-t border-[#1e293b]">
                {{ $news->links() }}
            </div>
        </div>
    </div>
@endsection