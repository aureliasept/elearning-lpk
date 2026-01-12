<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $query = Course::query();

        if (Schema::hasColumn('courses', 'teacher_id')) {
            $query->where('teacher_id', Auth::id());
        } elseif (Schema::hasColumn('courses', 'instruktur_id')) {
            $query->where('instruktur_id', Auth::id());
        }

        $courses = $query->latest()->get();

        return view('instructor.dashboard', compact('user', 'courses'));
    }
}