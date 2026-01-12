<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Peserta - GBI</title>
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
<body class="bg-navy-900 text-gray-200 font-sans antialiased">
    <nav class="bg-navy-900 border-b border-navy-700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <span class="text-gold-500 font-bold text-xl mr-8">GBI STUDENT</span>
                    <div class="hidden sm:flex space-x-4">
                        <a href="{{ route('student.dashboard') }}" class="text-white border-b-2 border-gold-500 px-3 py-2 text-sm font-medium">Dashboard</a>
                        <a href="{{ route('student.courses.index') }}" class="text-gray-400 hover:text-white px-3 py-2 text-sm font-medium">Materi Saya</a>
                        <a href="{{ route('student.news.index') }}" class="text-gray-400 hover:text-white px-3 py-2 text-sm font-medium">Berita & Info</a>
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
        <h1 class="text-2xl font-bold text-white mb-6">Halo, {{ Auth::user()->name }}</h1>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="bg-navy-800 p-6 rounded-lg border border-navy-700">
                <h2 class="text-lg font-bold text-gold-500 mb-4">Akses Cepat</h2>
                <a href="{{ route('student.courses.index') }}" class="block w-full text-center bg-navy-700 hover:bg-navy-600 border border-navy-600 text-white py-3 rounded transition">
                    Lihat Materi & Kursus
                </a>
            </div>
            
            <div class="bg-navy-800 p-6 rounded-lg border border-navy-700">
                <h2 class="text-lg font-bold text-white mb-4">Pengumuman Terbaru</h2>
                @if(($news ?? collect())->count() === 0)
                    <p class="text-gray-400 text-sm">Belum ada pengumuman.</p>
                @else
                    <div class="space-y-4">
                        @foreach($news as $item)
                            <a href="{{ route('student.news.show', $item->slug) }}" class="block rounded-lg border border-navy-700 hover:border-gold-500/60 bg-navy-900/40 overflow-hidden transition">
                                <div class="flex gap-4">
                                    <div class="w-28 h-20 bg-navy-700 shrink-0 overflow-hidden">
                                        @if($item->image)
                                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-28 h-20 object-cover">
                                        @else
                                            <div class="w-28 h-20 flex items-center justify-center text-gold-500 text-xs font-bold">GBI</div>
                                        @endif
                                    </div>
                                    <div class="py-3 pr-3">
                                        <div class="text-white font-bold text-sm leading-snug">
                                            {{ $item->title }}
                                        </div>
                                        <div class="text-xs text-gray-400 mt-1">
                                            {{ ($item->published_at ?? $item->created_at)?->format('d/m/Y') ?? '-' }}
                                        </div>
                                    </div>
                                </div>
                            </a>
                        @endforeach

                        <div class="pt-2">
                            <a href="{{ route('student.news.index') }}" class="inline-block text-gold-500 hover:text-gold-600 text-sm font-bold">Lihat semua berita &rarr;</a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>