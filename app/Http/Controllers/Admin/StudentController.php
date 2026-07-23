<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\ClassModel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StudentController extends Controller
{
    /**
     * Display a listing of students with search and filters.
     */
    public function index(Request $request)
    {
        $query = Student::with('class')->whereNull('deleted_at');

        // --- SEARCH ENGINE ---
        if ($request->filled('search')) {
            $search = trim($request->search);
            $searchTerms = explode(' ', $search);
            
            $query->where(function ($q) use ($searchTerms) {
                foreach ($searchTerms as $term) {
                    $term = trim($term);
                    if (!empty($term)) {
                        $q->orWhere('full_name', 'LIKE', "%{$term}%")
                          ->orWhere('admission_number', 'LIKE', "%{$term}%")
                          ->orWhere('guardian_name', 'LIKE', "%{$term}%")
                          ->orWhere('guardian_phone', 'LIKE', "%{$term}%")
                          ->orWhere('guardian_email', 'LIKE', "%{$term}%")
                          ->orWhere('address', 'LIKE', "%{$term}%")
                          ->orWhere('nationality', 'LIKE', "%{$term}%")
                          ->orWhere('religion', 'LIKE', "%{$term}%");
                    }
                }
            });
        }

        // --- CLASS FILTER ---
        if ($request->filled('class_id') && $request->class_id != '') {
            $query->where('class_id', $request->class_id);
        }

        // --- GENDER FILTER ---
        if ($request->filled('gender') && $request->gender != '') {
            $query->where('gender', $request->gender);
        }

        // --- STATUS FILTER ---
        if ($request->has('status') && $request->status !== '' && $request->status !== null) {
            $query->where('is_active', $request->status);
        }

        // --- DATE RANGE FILTER ---
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // --- SORTING ---
        $sortField = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');
        
        $sortMap = [
            'id' => 'id',
            'admission_number' => 'admission_number',
            'full_name' => 'full_name',
            'class_id' => 'class_id',
            'gender' => 'gender',
            'is_active' => 'is_active',
            'created_at' => 'created_at',
            'guardian_name' => 'guardian_name'
        ];
        
        $sortColumn = $sortMap[$sortField] ?? 'created_at';
        $query->orderBy($sortColumn, $sortDirection === 'asc' ? 'asc' : 'desc');

        // --- PAGINATION ---
        $perPage = $request->get('per_page', 15);
        $students = $query->paginate($perPage);
        $students->appends($request->except('page'));

        // --- GET CLASSES ---
        $classes = ClassModel::whereNull('deleted_at')
            ->orderBy('form')
            ->orderBy('stream')
            ->get();

        return view('admin.students.index', compact('students', 'classes'));
    }

    /**
     * Show the form for creating a new student.
     */
    public function create()
    {
        $classes = ClassModel::whereNull('deleted_at')
            ->orderBy('form')
            ->orderBy('stream')
            ->get();
        
        $academicYears = \App\Models\AcademicYear::whereNull('deleted_at')
            ->orderBy('year', 'desc')
            ->get();
        
        return view('admin.students.create', compact('classes', 'academicYears'));
    }

    /**
     * Store a newly created student in storage.
     * Creates a user account with role 'student' and default password 's1234'
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'admission_number' => 'required|string|unique:students,admission_number',
            'full_name' => 'required|string|max:255',
            'class_id' => 'required|exists:classes,id',
            'gender' => 'required|in:Male,Female,Other',
            'date_of_birth' => 'nullable|date',
            'guardian_name' => 'nullable|string|max:255',
            'guardian_phone' => 'nullable|string|max:20',
            'guardian_email' => 'nullable|email',
            'guardian_occupation' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'nationality' => 'nullable|string|max:100',
            'religion' => 'nullable|string|max:100',
            'enrollment_date' => 'nullable|date',
            'academic_year_id' => 'nullable|exists:academic_years,id',
            'is_active' => 'boolean'
        ]);

        try {
            DB::beginTransaction();

            // Generate a unique email
            $email = $validated['guardian_email'] ?? strtolower(str_replace(' ', '_', $validated['admission_number'])) . '@school.local';
            
            // Check if email already exists
            $existingUser = User::where('email', $email)->first();
            if ($existingUser) {
                $email = strtolower(str_replace(' ', '_', $validated['admission_number'])) . '_' . time() . '@school.local';
            }

            // 1. Create user account for student
            $user = User::create([
                'name' => $validated['full_name'],
                'email' => $email,
                'password' => Hash::make('s1234'), // Default password
                'role' => 'student',
                'phone' => $validated['guardian_phone'] ?? null,
                'address' => $validated['address'] ?? null,
                'is_active' => $validated['is_active'] ?? true,
            ]);

            // 2. Create student record linked to user
            $student = Student::create([
                'admission_number' => $validated['admission_number'],
                'full_name' => $validated['full_name'],
                'gender' => $validated['gender'],
                'date_of_birth' => $validated['date_of_birth'],
                'class_id' => $validated['class_id'],
                'academic_year_id' => $validated['academic_year_id'] ?? null,
                'user_id' => $user->id, // Link to user
                'guardian_name' => $validated['guardian_name'] ?? null,
                'guardian_phone' => $validated['guardian_phone'] ?? null,
                'guardian_email' => $validated['guardian_email'] ?? null,
                'guardian_occupation' => $validated['guardian_occupation'] ?? null,
                'address' => $validated['address'] ?? null,
                'nationality' => $validated['nationality'] ?? null,
                'religion' => $validated['religion'] ?? null,
                'enrollment_date' => $validated['enrollment_date'] ?? now(),
                'is_active' => $validated['is_active'] ?? true,
            ]);

            DB::commit();

            return redirect()->route('admin.students.index')
                ->with('success', "✅ Student created successfully!<br>👤 Name: {$student->full_name}<br>📧 Email: {$user->email}<br>🔑 Default Password: <strong>s1234</strong><br>📋 Admission: {$student->admission_number}");

        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            
            if ($e->getCode() == 23000) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Admission number "' . $validated['admission_number'] . '" already exists. Please use a different admission number.');
            }
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create student: ' . $e->getMessage());
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create student: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified student.
     */
    public function show($id)
    {
        $student = Student::with(['class', 'user'])->findOrFail($id);
        return view('admin.students.show', compact('student'));
    }

    /**
     * Show the form for editing the specified student.
     */
    public function edit($id)
    {
        $student = Student::findOrFail($id);
        
        $classes = ClassModel::whereNull('deleted_at')
            ->orderBy('form')
            ->orderBy('stream')
            ->get();
        
        $academicYears = \App\Models\AcademicYear::whereNull('deleted_at')
            ->orderBy('year', 'desc')
            ->get();
        
        return view('admin.students.edit', compact('student', 'classes', 'academicYears'));
    }

    /**
     * Update the specified student in storage.
     */
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $validated = $request->validate([
            'admission_number' => 'required|string|unique:students,admission_number,' . $id,
            'full_name' => 'required|string|max:255',
            'class_id' => 'required|exists:classes,id',
            'gender' => 'required|in:Male,Female,Other',
            'date_of_birth' => 'nullable|date',
            'guardian_name' => 'nullable|string|max:255',
            'guardian_phone' => 'nullable|string|max:20',
            'guardian_email' => 'nullable|email',
            'guardian_occupation' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'nationality' => 'nullable|string|max:100',
            'religion' => 'nullable|string|max:100',
            'enrollment_date' => 'nullable|date',
            'academic_year_id' => 'nullable|exists:academic_years,id',
            'is_active' => 'boolean'
        ]);

        try {
            DB::beginTransaction();

            // Update student record
            $student->update($validated);

            // Update associated user if exists
            if ($student->user_id) {
                $user = User::find($student->user_id);
                if ($user) {
                    $user->update([
                        'name' => $validated['full_name'],
                        'email' => $validated['guardian_email'] ?? $user->email,
                        'phone' => $validated['guardian_phone'] ?? $user->phone,
                        'address' => $validated['address'] ?? $user->address,
                        'is_active' => $validated['is_active'] ?? true,
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('admin.students.index')
                ->with('success', 'Student updated successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update student: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified student from storage (soft delete).
     */
    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        
        try {
            DB::beginTransaction();

            // Soft delete the student
            $student->delete();

            // Also soft delete the associated user if exists
            if ($student->user_id) {
                $user = User::find($student->user_id);
                if ($user) {
                    $user->delete(); // Soft delete user
                }
            }

            DB::commit();

            return redirect()->route('admin.students.index')
                ->with('success', 'Student deleted successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->with('error', 'Failed to delete student: ' . $e->getMessage());
        }
    }

    /**
     * Restore a soft deleted student.
     */
    public function restore($id)
    {
        $student = Student::withTrashed()->findOrFail($id);
        
        try {
            DB::beginTransaction();

            // Restore the student
            $student->restore();

            // Also restore the associated user if exists
            if ($student->user_id) {
                $user = User::withTrashed()->find($student->user_id);
                if ($user && $user->trashed()) {
                    $user->restore();
                }
            }

            DB::commit();

            return redirect()->route('admin.students.index')
                ->with('success', 'Student restored successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->with('error', 'Failed to restore student: ' . $e->getMessage());
        }
    }

    /**
     * Activate a student.
     */
    public function activate($id)
    {
        $student = Student::findOrFail($id);
        
        try {
            DB::beginTransaction();

            $student->update(['is_active' => true]);

            // Also activate the user if exists
            if ($student->user_id) {
                User::where('id', $student->user_id)->update(['is_active' => true]);
            }

            DB::commit();

            return redirect()->route('admin.students.index')
                ->with('success', 'Student activated successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->with('error', 'Failed to activate student: ' . $e->getMessage());
        }
    }

    /**
     * Deactivate a student.
     */
    public function deactivate($id)
    {
        $student = Student::findOrFail($id);
        
        try {
            DB::beginTransaction();

            $student->update(['is_active' => false]);

            // Also deactivate the user if exists
            if ($student->user_id) {
                User::where('id', $student->user_id)->update(['is_active' => false]);
            }

            DB::commit();

            return redirect()->route('admin.students.index')
                ->with('success', 'Student deactivated successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->with('error', 'Failed to deactivate student: ' . $e->getMessage());
        }
    }

    /**
     * Check if admission number exists (for AJAX validation).
     */
    public function checkAdmission(Request $request)
    {
        $admission = $request->get('admission');
        $exists = Student::where('admission_number', $admission)->exists();
        return response()->json(['exists' => $exists]);
    }

    /**
     * Export students data to CSV.
     */
    public function export(Request $request)
    {
        $query = Student::with('class')->whereNull('deleted_at');

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'LIKE', "%{$search}%")
                  ->orWhere('admission_number', 'LIKE', "%{$search}%")
                  ->orWhere('guardian_name', 'LIKE', "%{$search}%")
                  ->orWhere('guardian_phone', 'LIKE', "%{$search}%")
                  ->orWhere('guardian_email', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        if ($request->has('status') && $request->status !== '' && $request->status !== null) {
            $query->where('is_active', $request->status);
        }

        $students = $query->get();

        $filename = 'students_export_' . date('Y-m-d_His') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($students) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            fputcsv($file, [
                'ID', 'Admission Number', 'Full Name', 'Gender',
                'Date of Birth', 'Class', 'Guardian Name', 'Guardian Phone',
                'Guardian Email', 'Guardian Occupation', 'Address',
                'Nationality', 'Religion', 'Enrollment Date',
                'Status', 'Created At'
            ]);
            
            foreach ($students as $student) {
                $classDisplay = 'N/A';
                if ($student->class) {
                    $classDisplay = trim($student->class->form . ' ' . $student->class->stream);
                }
                
                fputcsv($file, [
                    $student->id,
                    $student->admission_number,
                    $student->full_name,
                    $student->gender ?? 'N/A',
                    $student->date_of_birth ?? 'N/A',
                    $classDisplay,
                    $student->guardian_name ?? 'N/A',
                    $student->guardian_phone ?? 'N/A',
                    $student->guardian_email ?? 'N/A',
                    $student->guardian_occupation ?? 'N/A',
                    $student->address ?? 'N/A',
                    $student->nationality ?? 'N/A',
                    $student->religion ?? 'N/A',
                    $student->enrollment_date ?? 'N/A',
                    $student->is_active ? 'Active' : 'Inactive',
                    $student->created_at->format('Y-m-d H:i:s')
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Get search suggestions for autocomplete.
     */
    public function searchSuggestions(Request $request)
    {
        $search = $request->get('q', '');
        if (strlen($search) < 2) {
            return response()->json([]);
        }

        $students = Student::where('full_name', 'LIKE', "%{$search}%")
            ->orWhere('admission_number', 'LIKE', "%{$search}%")
            ->orWhere('guardian_name', 'LIKE', "%{$search}%")
            ->orWhere('guardian_phone', 'LIKE', "%{$search}%")
            ->limit(10)
            ->get(['id', 'full_name', 'admission_number', 'guardian_name', 'guardian_phone']);

        return response()->json($students);
    }

    /**
     * Reset student password to default
     */
    public function resetPassword($id)
    {
        $student = Student::findOrFail($id);
        
        try {
            if ($student->user_id) {
                $user = User::find($student->user_id);
                if ($user) {
                    $user->update([
                        'password' => Hash::make('s1234')
                    ]);
                    
                    return redirect()->route('admin.students.index')
                        ->with('success', "Password reset to default 's1234' for {$student->full_name}");
                }
            }
            
            return redirect()->back()
                ->with('error', 'No user account found for this student.');
            
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to reset password: ' . $e->getMessage());
        }
    }
}