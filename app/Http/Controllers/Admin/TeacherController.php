<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TeacherController extends Controller
{
    // Default password for all teachers
    const DEFAULT_PASSWORD = 's1234';

    public function index()
    {
        $teachers = User::where('role', 'teacher')->paginate(15);
        return view('admin.teachers', compact('teachers'));
    }

    public function create()
    {
        return view('admin.teachers_create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        // Create teacher with default password
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make(self::DEFAULT_PASSWORD),
            'role' => 'teacher',
            'phone' => $request->phone,
            'address' => $request->address,
            'is_active' => true,
        ]);

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Teacher created successfully! Default password is: ' . self::DEFAULT_PASSWORD);
    }

    public function show(User $teacher)
    {
        return view('admin.teachers_show', compact('teacher'));
    }

    public function edit(User $teacher)
    {
        return view('admin.teachers_edit', compact('teacher'));
    }

    public function update(Request $request, User $teacher)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $teacher->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        $teacher->update($request->all());

        // Only update password if provided
        if ($request->filled('password')) {
            $teacher->update(['password' => Hash::make($request->password)]);
        }

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Teacher updated successfully!');
    }

    public function destroy(User $teacher)
    {
        $teacher->delete();
        return redirect()->route('admin.teachers.index')
            ->with('success', 'Teacher deleted successfully!');
    }

    // Reset teacher password to default
    public function resetPassword(User $teacher)
    {
        $teacher->update([
            'password' => Hash::make(self::DEFAULT_PASSWORD)
        ]);

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Password reset to default: ' . self::DEFAULT_PASSWORD);
    }
}
