<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Models\Student;
use Illuminate\Validation\Rule;

class StudentApiController extends Controller
{
    public function index(){
        $students = Student::with('program')
            ->latest()
            ->paginate(15);
        return response()->json($students);
    }
    
    public function show($id)
    {
        $student = Student::with('program')
            ->findOrFail($id);

        return response()->json($student);
    }
    
    public function store(Request $req){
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
        
        $student = Student::create($checked);
        
        return response()->json($student,201);
    }
    
    public function update(Request $req, $id)
    {
        $student = Student::findOrFail($id);

        $checked = $req->validate([
        'program_id' => ['required', 'integer', 'exists:programs,program_id'],
        'student_number' => ['required' , 'string', Rule::unique('students', 'student_number')->ignore($student->student_id, 'student_id')],
        'first_name' => ['required' , 'string' , 'max:100'],
        'middle_name' => ['nullable' , 'string' , 'max:100'],
        'last_name' => ['required' , 'string' , 'max:100'],
        'birth_date' => ['required' , 'date' ],
        'sex' => ['required' , 'in:MALE,FEMALE'],
        'email' => ['nullable' ,'email', Rule::unique('students', 'email')->ignore($student->student_id, 'student_id')],
        'contact_number' => ['nullable','string'],
        'address' => ['required' , 'string'],
        'status' => ['required' , 'in:Active,Dropped,Offsem']

        ]);

        $student->update($checked);

        return response()->json($student);
    }
    
    public function destroy($id)
    {
        $student = Student::findOrFail($id);

        $student->delete();

        return response()->json([
            'message' => 'Student deleted successfully'
        ]);
    }
}
