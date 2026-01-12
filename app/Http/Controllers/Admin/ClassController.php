<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Student;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    public function reguler(Request $request)
    {
        return $this->indexByType($request, 'reguler');
    }

    public function karyawan(Request $request)
    {
        return $this->indexByType($request, 'karyawan');
    }

    private function indexByType(Request $request, string $type)
    {
        $activeYear = AcademicYear::where('is_active', true)->first();
        $yearId = $request->query('year');

        $selectedYearId = $yearId ?: ($activeYear?->id);

        $years = AcademicYear::orderByDesc('start_date')->get();

        $studentsQuery = Student::with(['user', 'academicYear'])
            ->where('type', $type);

        if ($selectedYearId) {
            $studentsQuery->where('academic_year_id', $selectedYearId);
        }

        if ($request->filled('search')) {
            $search = $request->string('search');
            $studentsQuery->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $students = $studentsQuery->latest()->paginate(10)->withQueryString();

        $selectedYear = $selectedYearId ? $years->firstWhere('id', (int) $selectedYearId) : null;

        return view('admin.classes.' . $type, [
            'students' => $students,
            'type' => $type,
            'years' => $years,
            'activeYear' => $activeYear,
            'selectedYear' => $selectedYear,
            'selectedYearId' => $selectedYearId,
        ]);
    }
}
