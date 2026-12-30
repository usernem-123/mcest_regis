<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use Inertia\Inertia;

class StudentController extends Controller
{
    public function fetchStudents(){
        $students = Student::with('program')
            ->latest()
            ->paginate(15);
            
        return Inertia::render('students/Index', [
           'students' => $students 
        ]);
    }
    
    public function createStudent(Request $req){
        $checked = $req->validate([
        'program_id' => ['required' , 'integer', 'exists:programs,program_id'],
        'student_number' => ['required' , 'string', 'unique:students,student_number'],
        'first_name' => ['required' , 'string' , 'max:100'],
        'middle_name' => ['nullable' , 'string' , 'max:100'],
        'last_name' => ['required' , 'string' , 'max:100'],
        'birth_date' => ['required' , 'date' ],
        'sex' => ['required' , 'in:MALE,FEMALE'],
        'email' => ['nullable' ,'email', 'unique:students,email'],
        'contact_number' => ['nullable','string'],
        'address' => ['required' , 'string'],
        'status' => ['required' , 'in:Active,Dropped,Offsem']
        ]);
        
        Student::create([
        'program_id' => $checked['program_id'],
        'student_number' => $checked['student_number'],
        'first_name' => $checked['first_name'],
        'middle_name' => $checked['middle_name'],
        'last_name' => $checked['last_name'],
        'birth_date' => $checked['birth_date'],
        'sex' => $checked['sex'],
        'email' => $checked['email'],
        'contact_number' => $checked['contact_number'],
        'address' => $checked['address'],
        'status' => $checked['status'],
        ]);
        
        return back()->with('success' , 'Student created successfully');
    }
}
