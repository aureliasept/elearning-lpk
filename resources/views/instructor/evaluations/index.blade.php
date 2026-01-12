@extends('layouts.app')

@section('content')
<div class="min-h-screen py-12" style="background-color: #0f172a; color: white;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex items-center justify-between gap-4 mb-8">
            <div>
                <div class="text-xs font-bold uppercase tracking-widest text-gray-400">Instruktur</div>
                <h1 class="text-3xl font-bold uppercase tracking-tight text-white mt-2">Nilai & Evaluasi</h1>
                <p class="text-gray-400 text-sm mt-2">Buat dan kelola Quiz untuk evaluasi pembelajaran.</p>
            </div>

            <a href="{{ route('instruktur.evaluations.create') }}"
               class="px-5 py-2 rounded bg-[#c9a341] text-[#0f172a] font-bold uppercase tracking-widest no-underline">
                + Buat Quiz
            </a>
        </div>

        @if(session('success'))
            <div class="rounded-xl border border-gray-700 shadow-xl p-4 mb-6" style="background-color: #1e293b;">
                <div class="text-sm text-white">
                    <span class="font-bold" style="color: #c9a341;">Sukses:</span>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if($quizzes->count() === 0)
            <div class="rounded-xl border border-gray-700 shadow-xl p-8" style="background-color: #1e293b;">
                <div class="text-sm text-gray-300">Belum ada quiz.</div>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($quizzes as $quiz)
                    <div class="rounded-xl shadow-xl overflow-hidden" style="background-color: #1e293b; border: 1px solid rgba(201,163,65,0.35);">
                        <div class="p-6">
                            <div class="text-xs font-bold uppercase tracking-widest" style="color: #c9a341;">Quiz</div>
                            <div class="mt-2 text-xl font-extrabold text-white">{{ $quiz->title }}</div>

                            <div class="mt-4 text-sm text-gray-300">
                                Durasi: <span class="font-bold" style="color:#c9a341;">{{ $quiz->duration }}</span> menit
                            </div>

                            <div class="mt-1 text-sm text-gray-300">
                                Passing Grade: <span class="font-bold" style="color:#c9a341;">{{ $quiz->passing_grade }}</span>
                            </div>

                            <div class="mt-6 flex items-center justify-end gap-2">
                                <a href="{{ route('instruktur.evaluations.grades.show', $quiz->id) }}"
                                   class="px-4 py-2 rounded border border-blue-500/40 text-blue-200 font-bold uppercase tracking-widest hover:bg-white/5 transition no-underline"
                                   style="background-color: rgba(59,130,246,0.12);">
                                    Lihat Nilai
                                </a>
                                <a href="{{ route('instruktur.evaluations.show', $quiz->id) }}"
                                   class="px-4 py-2 rounded border border-gray-700 text-white font-bold uppercase tracking-widest hover:bg-white/5 transition no-underline"
                                   style="background-color: #0f172a;">
                                    Kelola
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

    </div>
</div>
@endsection
