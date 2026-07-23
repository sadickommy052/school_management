<?php

namespace App\Console\Commands;

use App\Models\Student;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateStudentUsers extends Command
{
    protected $signature = 'students:create-users';
    protected $description = 'Create user accounts for students without user_id';

    public function handle()
    {
        $students = Student::whereNull('user_id')->get();
        
        if ($students->isEmpty()) {
            $this->info('All students already have user accounts!');
            return;
        }
        
        $this->info("Found {$students->count()} students without user accounts.");
        
        foreach ($students as $student) {
            $email = $student->guardian_email ?? strtolower(str_replace(' ', '_', $student->admission_number)) . '@school.local';
            
            $existingUser = User::where('email', $email)->first();
            if ($existingUser) {
                $email = strtolower(str_replace(' ', '_', $student->admission_number)) . '_' . time() . '@school.local';
            }
            
            $user = User::create([
                'name' => $student->full_name,
                'email' => $email,
                'password' => Hash::make('s1234'),
                'role' => 'student',
                'phone' => $student->guardian_phone,
                'address' => $student->address,
                'is_active' => $student->is_active ?? true,
            ]);
            
            $student->update(['user_id' => $user->id]);
            
            $this->line("✅ Created user for: {$student->full_name} ({$student->admission_number})");
            $this->line("   Email: {$user->email}, Password: s1234");
        }
        
        $this->info("\n🎉 All students now have user accounts!");
    }
}