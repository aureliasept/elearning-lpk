<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Enrollment;
use App\Models\News;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Optimasi: Gunakan Eager Loading & Limit
        // Menggunakan user_id pada enrollment (sesuai database Anda)
        $enrollments = Enrollment::where('user_id', $user->id)
            ->with(['course.teacher.user']) 
            ->latest()
            ->take(5) // Limit agar tidak berat
            ->get();

        $news = News::query()
            ->where('status', 'publish')
            ->orderByRaw('COALESCE(published_at, created_at) DESC')
            ->take(3)
            ->get();

        return view('student.dashboard', compact('user', 'enrollments', 'news'));
    }
}