<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class ModuleController extends Controller
{
    public function index()
    {
        $query = Module::query();

        if (Schema::hasColumn('modules', 'course_id') && Schema::hasColumn('courses', 'teacher_id')) {
            $query->whereHas('course', function ($q) {
                $q->where('teacher_id', Auth::id());
            });
        }

        if (Schema::hasColumn('modules', 'course_id') && Schema::hasColumn('courses', 'instruktur_id')) {
            $query->whereHas('course', function ($q) {
                $q->where('instruktur_id', Auth::id());
            });
        }

        $modules = $query->latest()->get();

        return view('instructor.modules.index', compact('modules'));
    }

    public function create()
    {
        $courseId = request('course_id');

        $course = null;
        if ($courseId) {
            $courseQuery = Course::query();
            if (Schema::hasColumn('courses', 'teacher_id')) {
                $courseQuery->where('teacher_id', Auth::id());
            } elseif (Schema::hasColumn('courses', 'instruktur_id')) {
                $courseQuery->where('instruktur_id', Auth::id());
            }

            $course = $courseQuery->findOrFail($courseId);
        }

        return view('instructor.modules.create', compact('course'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => ['required', 'integer'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
        ]);

        $courseQuery = Course::query();
        if (Schema::hasColumn('courses', 'teacher_id')) {
            $courseQuery->where('teacher_id', Auth::id());
        } elseif (Schema::hasColumn('courses', 'instruktur_id')) {
            $courseQuery->where('instruktur_id', Auth::id());
        }
        $course = $courseQuery->findOrFail($validated['course_id']);

        $filePath = null;
        $fileType = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('modules', 'public');
            $fileType = $request->file('file')->getClientOriginalExtension();
        }

        $data = [
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
        ];

        if (Schema::hasColumn('modules', 'course_id')) {
            $data['course_id'] = $course->id;
        }

        if (Schema::hasColumn('modules', 'file_path')) {
            $data['file_path'] = $filePath;
        }

        if (Schema::hasColumn('modules', 'file_type')) {
            $data['file_type'] = $fileType ?: 'pdf';
        }

        Module::create($data);

        return redirect()->route('instructor.courses.show', $course->id)->with('success', 'Modul berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $module = Module::findOrFail($id);

        $course = null;
        if (Schema::hasColumn('modules', 'course_id') && $module->course_id) {
            $courseQuery = Course::query();
            if (Schema::hasColumn('courses', 'teacher_id')) {
                $courseQuery->where('teacher_id', Auth::id());
            } elseif (Schema::hasColumn('courses', 'instruktur_id')) {
                $courseQuery->where('instruktur_id', Auth::id());
            }
            $course = $courseQuery->findOrFail($module->course_id);
        }

        return view('instructor.modules.create', compact('course', 'module'));
    }

    public function update(Request $request, int $id)
    {
        $module = Module::findOrFail($id);

        $validated = $request->validate([
            'course_id' => ['required', 'integer'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
        ]);

        $courseQuery = Course::query();
        if (Schema::hasColumn('courses', 'teacher_id')) {
            $courseQuery->where('teacher_id', Auth::id());
        } elseif (Schema::hasColumn('courses', 'instruktur_id')) {
            $courseQuery->where('instruktur_id', Auth::id());
        }
        $course = $courseQuery->findOrFail($validated['course_id']);

        $data = [
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
        ];

        if (Schema::hasColumn('modules', 'course_id')) {
            $data['course_id'] = $course->id;
        }

        if ($request->hasFile('file') && Schema::hasColumn('modules', 'file_path')) {
            if ($module->file_path) {
                Storage::disk('public')->delete($module->file_path);
            }
            $data['file_path'] = $request->file('file')->store('modules', 'public');

            if (Schema::hasColumn('modules', 'file_type')) {
                $data['file_type'] = $request->file('file')->getClientOriginalExtension();
            }
        }

        $module->update($data);

        return redirect()->route('instructor.courses.show', $course->id)->with('success', 'Modul berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $module = Module::findOrFail($id);

        $courseId = Schema::hasColumn('modules', 'course_id') ? ($module->course_id ?? null) : null;

        if (Schema::hasColumn('modules', 'file_path') && $module->file_path) {
            Storage::disk('public')->delete($module->file_path);
        }

        $module->delete();

        if ($courseId) {
            return redirect()->route('instructor.courses.show', $courseId)->with('success', 'Modul berhasil dihapus.');
        }

        return redirect()->route('instructor.dashboard')->with('success', 'Modul berhasil dihapus.');
    }
}