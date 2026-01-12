<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $news->title }} - Berita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: { 900: '#0b1220', 800: '#111b2e', 700: '#1a2639' },
                        gold: { 500: '#d4af37', 600: '#b8962e' }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-navy-900 text-gray-200 font-sans antialiased min-h-screen">
    <nav class="bg-navy-900 border-b border-navy-700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <span class="text-gold-500 font-bold text-xl mr-8">GBI STUDENT</span>
                    <div class="hidden sm:flex space-x-4">
                        <a href="{{ route('student.dashboard') }}" class="text-gray-400 hover:text-white px-3 py-2 text-sm font-medium">Dashboard</a>
                        <a href="{{ route('student.courses.index') }}" class="text-gray-400 hover:text-white px-3 py-2 text-sm font-medium">Materi Saya</a>
                        <a href="{{ route('student.news.index') }}" class="text-white border-b-2 border-gold-500 px-3 py-2 text-sm font-medium">Berita & Info</a>
                    </div>
                </div>
                <div class="flex items-center">
                    <span class="text-sm text-gray-300 mr-4">{{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="mb-6">
            <a href="{{ route('student.news.index') }}" class="text-sm font-bold text-gray-400 hover:text-gold-500 transition">&larr; Kembali ke daftar berita</a>
        </div>

        <div class="rounded-2xl overflow-hidden border border-navy-700 bg-navy-800 shadow-xl">
            @if($news->image)
                <div class="w-full h-64 md:h-96 overflow-hidden bg-navy-700">
                    <img src="{{ $news->image_url }}" alt="{{ $news->title }}" class="w-full h-full object-cover">
                </div>
            @endif

            <div class="p-6 md:p-10">
                <div class="flex items-center gap-3 mb-4">
                    <span class="px-3 py-1 bg-gold-500 text-navy-900 text-[10px] font-bold rounded uppercase tracking-wider">Berita</span>
                    <span class="text-xs text-gray-400">{{ ($news->published_at ?? $news->created_at)?->format('d/m/Y') ?? '-' }}</span>
                </div>

                <h1 class="text-2xl md:text-4xl font-bold text-white leading-tight">{{ $news->title }}</h1>

                <div class="mt-8 text-gray-300 leading-relaxed whitespace-pre-line">
                    {{ $news->content }}
                </div>

                <div class="mt-10 pt-6 border-t border-navy-700">
                    <div class="text-xs text-gray-500 uppercase tracking-widest">Diposting oleh</div>
                    <div class="text-white font-semibold mt-1">{{ $news->author->name ?? 'Admin' }}</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
