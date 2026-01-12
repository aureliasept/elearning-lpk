@extends('admin.layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
    
    <div class="mb-6">
        <a href="{{ route('admin.news.index') }}" class="inline-flex items-center gap-2 text-slate-400 hover:text-[#d4af37] transition-colors font-medium text-sm uppercase tracking-wider">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Daftar Berita
        </a>
    </div>

    <div class="bg-[#1e293b] border border-gray-800 rounded-2xl overflow-hidden shadow-2xl">
        
        @if($news->image)
        <div class="w-full h-64 md:h-96 relative">
            <img src="{{ $news->image_url }}" alt="{{ $news->title }}" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-[#1e293b] to-transparent opacity-90"></div>
        </div>
        @endif

        <div class="p-6 md:p-10 {{ $news->image ? '-mt-20 relative z-10' : '' }}">
            <div class="flex items-center gap-4 mb-4">
                <span class="px-3 py-1 bg-[#c9a341] text-[#0f172a] text-[10px] font-bold rounded uppercase tracking-wider">
                    Berita Sekolah
                </span>
                <span class="text-slate-300 text-xs font-medium">
                    {{ ($news->published_at ?? $news->created_at)?->format('d/m/Y') ?? '-' }}
                </span>
            </div>

            <h1 class="text-2xl md:text-4xl font-bold text-white mb-8 leading-tight">
                {{ $news->title }}
            </h1>

            <div class="prose prose-invert prose-lg max-w-none text-slate-300 leading-relaxed">
                {!! nl2br(e($news->content)) !!}
            </div>

            <div class="mt-10 pt-6 border-t border-gray-700">
                <p class="text-xs text-slate-500 uppercase tracking-widest mb-1">Diposting Oleh</p>
                <p class="text-white font-medium">{{ $news->author->name ?? 'Admin' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection