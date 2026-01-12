<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita & Info - Peserta</title>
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

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-white">Berita & Info</h1>
                <p class="text-sm text-gray-400 mt-1">Informasi terbaru dari LPK Garuda Bakti Internasional</p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($news as $item)
                <a href="{{ route('student.news.show', $item->slug) }}" class="group rounded-xl overflow-hidden border border-navy-700 bg-navy-800 hover:border-gold-500/60 transition">
                    <div class="h-44 bg-navy-700 overflow-hidden">
                        @if($item->image)
                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-44 object-cover group-hover:scale-105 transition duration-500">
                        @else
                            <div class="w-full h-44 flex items-center justify-center text-gold-500 font-bold">GBI</div>
                        @endif
                    </div>
                    <div class="p-5">
                        <div class="text-xs text-gray-400 mb-2">{{ ($item->published_at ?? $item->created_at)?->format('d/m/Y') ?? '-' }}</div>
                        <h2 class="text-white font-bold leading-snug group-hover:text-gold-500 transition line-clamp-2">{{ $item->title }}</h2>
                        <p class="text-sm text-gray-400 mt-2 line-clamp-3">{{ \Illuminate\Support\Str::limit(strip_tags($item->content), 120) }}</p>
                        <div class="mt-4 text-sm font-bold text-gold-500">Baca Selengkapnya &rarr;</div>
                    </div>
                </a>
            @empty
                <div class="col-span-3 text-center text-gray-400 border border-dashed border-navy-700 rounded-xl py-10">Belum ada berita yang dipublish.</div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $news->links() }}
        </div>
    </div>
</body>
</html>
