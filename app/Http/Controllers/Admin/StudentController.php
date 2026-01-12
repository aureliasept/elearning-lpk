<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Student;
use App\Models\AcademicYear;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StudentController extends Controller
{
    private function resolveAcademicYearId(?string $academicYearId, ?string $entryDate): ?int
    {
        $yearId = $academicYearId ? (int) $academicYearId : null;

        if ($entryDate) {
            $matchedYear = AcademicYear::whereDate('start_date', '<=', $entryDate)
                ->whereDate('end_date', '>=', $entryDate)
                ->orderByDesc('start_date')
                ->first();

            if ($matchedYear) {
                return (int) $matchedYear->id;
            }

            return $yearId;
        }

        return $yearId;
    }

    private function normalizeGender(?string $gender): ?string
    {
        if ($gender === null || $gender === '') {
            return null;
        }

        $gender = trim($gender);

        return match ($gender) {
            'L', 'l', 'Laki-laki', 'Laki - laki', 'Laki laki' => 'L',
            'P', 'p', 'Perempuan' => 'P',
            default => $gender,
        };
    }

    /**
     * Menampilkan daftar siswa berdasarkan tipe kelas.
     */
    public function indexByType(Request $request, $type)
    {
        // Validasi tipe
        if (!in_array($type, ['reguler', 'karyawan'])) {
            abort(404);
        }

        $query = Student::with('user')->where('type', $type);

        // Filter Pencarian
        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            })->orWhere('phone', 'LIKE', "%{$search}%")
              ->orWhere('address', 'LIKE', "%{$search}%")
              ->orWhere('birth_place', 'LIKE', "%{$search}%");
        }

        if ($request->has('year')) {
            $query->where('academic_year_id', $request->year);
        }

        $students = $query->latest()->paginate(10);
        
        // Memanggil view spesifik sesuai request
        return view('admin.classes.' . $type, compact('students', 'type'));
    }

    public function create()
    {
        $type = request('type');
        if (!in_array($type, ['reguler', 'karyawan'])) {
            $type = 'reguler';
        }

        $years = AcademicYear::orderByDesc('start_date')->get();
        $activeYear = AcademicYear::where('is_active', true)->first();
        $selectedYearId = request('year') ?: ($activeYear?->id);

        return view('admin.students.create', [
            'type' => $type,
            'years' => $years,
            'activeYear' => $activeYear,
            'selectedYearId' => $selectedYearId,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            // User Data
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            
            // Student Data
            'classroom' => 'required|string',
            'type' => 'required|in:reguler,karyawan',
            'academic_year_id' => 'nullable|exists:academic_years,id',
            'entry_date' => 'nullable|date',
            'gender' => 'nullable|in:L,P,Laki-laki,Perempuan',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'birth_place' => 'nullable|string',
            'birth_date' => 'nullable|date',
        ]);

        $request->merge([
            'gender' => $this->normalizeGender($request->gender),
        ]);

        $yearId = null;
        if ($request->filled('entry_date')) {
            $matchedYearId = $this->resolveAcademicYearId(null, $request->entry_date);

            if ($matchedYearId) {
                $yearId = $matchedYearId;
                $request->merge(['academic_year_id' => $matchedYearId]);
            } else {
                $yearId = $request->filled('academic_year_id') ? (int) $request->academic_year_id : null;

                if (!$yearId) {
                    throw ValidationException::withMessages([
                        'entry_date' => 'Tanggal masuk tidak masuk ke periode mana pun. Silakan pilih Periode Pelatihan secara manual.',
                    ]);
                }
            }
        } else {
            $yearId = $request->filled('academic_year_id') ? (int) $request->academic_year_id : null;

            if (!$yearId) {
                throw ValidationException::withMessages([
                    'academic_year_id' => 'Periode Pelatihan wajib dipilih.',
                ]);
            }
        }

        DB::transaction(function () use ($request, $yearId) {
            // 1. Buat User
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'student',
            ]);

            // Strategi NIS: tidak ditampilkan di UI, tetap diisi otomatis agar insert aman (kolom DB unique & required).
            $nis = 'AUTO-' . now()->format('YmdHisv');
            while (Student::where('nis', $nis)->exists()) {
                $nis = 'AUTO-' . now()->format('YmdHisv');
            }

            // 2. Buat Profil Student
            Student::create([
                'user_id' => $user->id,
                'nis' => $nis,
                'classroom' => $request->classroom,
                'type' => $request->type,
                'academic_year_id' => $yearId,
                'entry_date' => $request->entry_date,
                'gender' => $request->gender,
                'phone' => $request->phone,
                'address' => $request->address,
                'birth_place' => $request->birth_place,
                'birth_date' => $request->birth_date,
            ]);
        });

        // Redirect ke halaman list kelas yang sesuai
        return redirect()->route('admin.classes.' . $request->type, ['year' => $yearId])
            ->with('success', 'Siswa berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $student = Student::with('user')->findOrFail($id);
        $years = AcademicYear::orderByDesc('start_date')->get();
        $activeYear = AcademicYear::where('is_active', true)->first();

        return view('admin.students.edit', [
            'student' => $student,
            'years' => $years,
            'activeYear' => $activeYear,
        ]);
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        $user = $student->user;

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:8',
            
            'classroom' => 'required|string',
            'type' => 'required|in:reguler,karyawan',
            'academic_year_id' => 'nullable|exists:academic_years,id',
            'entry_date' => 'nullable|date',
            'gender' => 'nullable|in:L,P,Laki-laki,Perempuan',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'birth_place' => 'nullable|string',
            'birth_date' => 'nullable|date',
        ]);

        $request->merge([
            'gender' => $this->normalizeGender($request->gender),
        ]);

        $yearId = null;
        if ($request->filled('entry_date')) {
            $matchedYearId = $this->resolveAcademicYearId(null, $request->entry_date);

            if ($matchedYearId) {
                $yearId = $matchedYearId;
                $request->merge(['academic_year_id' => $matchedYearId]);
            } else {
                $yearId = $request->filled('academic_year_id') ? (int) $request->academic_year_id : null;

                if (!$yearId) {
                    throw ValidationException::withMessages([
                        'entry_date' => 'Tanggal masuk tidak masuk ke periode mana pun. Silakan pilih Periode Pelatihan secara manual.',
                    ]);
                }
            }
        } else {
            $yearId = $request->filled('academic_year_id') ? (int) $request->academic_year_id : null;

            if (!$yearId) {
                throw ValidationException::withMessages([
                    'academic_year_id' => 'Periode Pelatihan wajib dipilih.',
                ]);
            }
        }

        DB::transaction(function () use ($request, $user, $student, $yearId) {
            // Update User
            $userData = [
                'name' => $request->name,
                'email' => $request->email,
            ];
            
            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }
            
            $user->update($userData);

            // Update Student
            $student->update([
                'classroom' => $request->classroom,
                'type' => $request->type,
                'academic_year_id' => $yearId,
                'entry_date' => $request->entry_date,
                'gender' => $request->gender,
                'phone' => $request->phone,
                'address' => $request->address,
                'birth_place' => $request->birth_place,
                'birth_date' => $request->birth_date,
            ]);
        });

        return redirect()->route('admin.classes.' . $student->type, ['year' => $yearId])
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $user = $student->user;
        $type = $student->type;
        $yearId = $student->academic_year_id;

        DB::transaction(function () use ($student, $user) {
            $student->delete();
            if($user) $user->delete();
        });

        return redirect()->route('admin.classes.' . $type, ['year' => $yearId])
            ->with('success', 'Data siswa berhasil dihapus.');
    }
}