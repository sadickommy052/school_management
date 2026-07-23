<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Student;
use App\Models\ClassModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * Show login form
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle login request - Supports both email and admission number
     */
    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $login = $request->login;
        $password = $request->password;

        // Check if login is admission number or email
        $user = null;
        $loginType = 'email';

        // Try to find user by email first
        $user = User::where('email', $login)->first();

        // If not found by email, try to find by admission number
        if (!$user) {
            $student = Student::where('admission_number', $login)->first();
            if ($student && $student->user_id) {
                $user = User::find($student->user_id);
                $loginType = 'admission_number';
            }
        }

        // If no user found, return error
        if (!$user) {
            throw ValidationException::withMessages([
                'login' => 'No account found with this email or admission number.',
            ]);
        }

        // Check if user is active
        if (!$user->is_active) {
            throw ValidationException::withMessages([
                'login' => 'Your account has been deactivated. Please contact administrator.',
            ]);
        }

        // Attempt login
        $credentials = [
            'email' => $user->email,
            'password' => $password
        ];

        if (Auth::attempt($credentials, $request->has('remember'))) {
            $request->session()->regenerate();
            
            $user = Auth::user();
            
            // Update last login
            $user->update(['last_login_at' => now()]);

            // Redirect based on role
            return $this->redirectBasedOnRole($user);
        }

        // If login fails, check if it's a student with default password
        if ($user->isStudent()) {
            // Check if password matches 's1234' (default for students)
            if (Hash::check('s1234', $user->password)) {
                // Login with default password
                Auth::login($user, $request->has('remember'));
                $request->session()->regenerate();
                
                $user->update(['last_login_at' => now()]);
                
                return $this->redirectBasedOnRole($user);
            }
        }

        throw ValidationException::withMessages([
            'password' => 'The provided password is incorrect.',
        ]);
    }

    /**
     * Show registration form
     */
    public function showRegistrationForm()
    {
        $classes = ClassModel::where('is_active', true)->get();
        return view('auth.register', compact('classes'));
    }

    /**
     * Handle registration request
     */
    public function register(Request $request)
    {
        $validator = $this->validateRegistration($request);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Create user
            $user = $this->createUser($request);

            // Create student profile
            $student = $this->createStudent($request, $user);

            // Fire registered event
            event(new Registered($user));

            // Log the user in
            Auth::login($user);

            return redirect()->route('student.dashboard')
                ->with('success', 'Registration successful! You can also login using your admission number.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Registration failed. Please try again. ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Validate registration data
     */
    protected function validateRegistration(Request $request)
    {
        return Validator::make($request->all(), [
            'full_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'admission_number' => 'required|string|max:50|unique:students,admission_number',
            'gender' => 'required|in:Male,Female',
            'date_of_birth' => 'required|date|before:today|after:' . date('Y-m-d', strtotime('-18 years')),
            'class_id' => 'required|exists:classes,id',
            'guardian_name' => 'required|string|max:255',
            'guardian_phone' => 'required|string|max:20',
            'guardian_email' => 'nullable|email|max:255',
            'guardian_occupation' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:500',
            'nationality' => 'nullable|string|max:100',
            'religion' => 'nullable|string|max:100',
            'terms' => 'accepted',
        ], [
            'full_name.required' => 'Full name is required.',
            'email.required' => 'Email address is required.',
            'email.unique' => 'This email is already registered.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.confirmed' => 'Password confirmation does not match.',
            'admission_number.required' => 'Admission number is required.',
            'admission_number.unique' => 'This admission number is already registered.',
            'gender.required' => 'Gender is required.',
            'date_of_birth.required' => 'Date of birth is required.',
            'date_of_birth.before' => 'Date of birth must be in the past.',
            'date_of_birth.after' => 'Student must be under 18 years old.',
            'class_id.required' => 'Class selection is required.',
            'guardian_name.required' => 'Guardian name is required.',
            'guardian_phone.required' => 'Guardian phone number is required.',
            'terms.accepted' => 'You must accept the terms and conditions.',
        ]);
    }

    /**
     * Create a new user
     */
    protected function createUser(Request $request)
    {
        return User::create([
            'name' => $request->full_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'student',
            'phone' => $request->guardian_phone,
            'address' => $request->address,
            'is_active' => true,
        ]);
    }

    /**
     * Create a new student profile
     */
    protected function createStudent(Request $request, User $user)
    {
        return Student::create([
            'full_name' => $request->full_name,
            'admission_number' => $request->admission_number,
            'gender' => $request->gender,
            'date_of_birth' => $request->date_of_birth,
            'class_id' => $request->class_id,
            'user_id' => $user->id,
            'guardian_name' => $request->guardian_name,
            'guardian_phone' => $request->guardian_phone,
            'guardian_email' => $request->guardian_email,
            'guardian_occupation' => $request->guardian_occupation,
            'address' => $request->address,
            'nationality' => $request->nationality,
            'religion' => $request->religion,
            'enrollment_date' => now(),
            'is_active' => true,
        ]);
    }

    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'You have been logged out successfully.');
    }

    /**
     * Show forgot password form
     */
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle forgot password request
     */
    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.exists' => 'No account found with this email address.',
        ]);

        try {
            // Send password reset link
            $status = Password::sendResetLink(
                $request->only('email')
            );

            if ($status === Password::RESET_LINK_SENT) {
                return back()->with('success', 'Password reset link has been sent to your email.');
            }

            return back()->with('error', 'Unable to send password reset link. Please try again.');

        } catch (\Exception $e) {
            return back()->with('error', 'An error occurred. Please try again later.');
        }
    }

    /**
     * Show reset password form
     */
    public function showResetForm($token)
    {
        return view('auth.reset-password', ['token' => $token]);
    }

    /**
     * Handle password reset
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email|exists:users,email',
            'password' => 'required|min:8|confirmed',
        ], [
            'email.required' => 'Email address is required.',
            'email.exists' => 'No account found with this email address.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.confirmed' => 'Password confirmation does not match.',
        ]);

        try {
            $status = Password::reset(
                $request->only('email', 'password', 'password_confirmation', 'token'),
                function ($user, $password) {
                    $user->forceFill([
                        'password' => Hash::make($password)
                    ])->save();
                }
            );

            if ($status === Password::PASSWORD_RESET) {
                return redirect()->route('login')->with('success', 'Password has been reset successfully.');
            }

            return back()->with('error', 'Invalid token or email. Please try again.');

        } catch (\Exception $e) {
            return back()->with('error', 'An error occurred. Please try again later.');
        }
    }

    /**
     * Redirect user based on role
     */
    protected function redirectBasedOnRole(User $user)
    {
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard')->with('success', 'Welcome back, Administrator!');
        } elseif ($user->isTeacher()) {
            return redirect()->route('teacher.dashboard')->with('success', 'Welcome back, Teacher!');
        } elseif ($user->isStudent()) {
            return redirect()->route('student.dashboard')->with('success', 'Welcome back, Student!');
        }

        return redirect('/');
    }

    /**
     * Show login form with redirect if already authenticated
     */
    public function showLoginFormIfGuest()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }
        return $this->showLoginForm();
    }
}