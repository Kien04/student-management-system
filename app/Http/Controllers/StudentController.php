<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $student_code = Student::generateStudentCode();
        $role = Auth::guard('teacher')->user();
        $teachers = Teacher::all(); // 获取所有教师，用于前端表单下拉选择

        //Filtering Role
        if ($role->role == 'teacher'){
            $students = Student::where('class_teacher_id',$role->id)->with('classTeacher')->get();
        }
        else{
            $students = Student::with('classTeacher')->get();
        }


        return view('students.index', compact('students', 'student_code', 'teachers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = $request->validate([
            'name' => 'required',
            'gender' => 'required|in:Male,Female',
            'age' => 'required|integer|min:1',
            'score' => 'required|numeric|min:0',
            'grade' => 'required',
            'class' => 'required',
            'class_teacher_id' => 'nullable|exists:teachers,id',
        ]);

        Student::create($validated);

        return redirect()->route('students.index')->with('success','Student has been created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request->validate([
            'name' => 'required|string|max:255',
            'gender' => 'required|in:Male,Female',
            'age' => 'required|integer|min:1',
            'score' => 'required|numeric|min:0',
            'grade' => 'required|string|max:255',
            'class' => 'required|string|max:255',
            'class_teacher_id' => 'nullable|exists:teachers,id',
        ]);

        $student = Student::findOrFail($id);

        $student->update([
            'name' => $request['name'],
            'gender' => $request['gender'],
            'age' => $request['age'],
            'score' => $request['score'],
            'grade' => $request['grade'],
            'class' => $request['class'],
            'class_teacher_id' => $request['class_teacher_id'],
        ]);
        return redirect()->route("students.index")->with('success', 'Student has been updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->route('students.index')->with('success','Student has been deleted successfully!');
    }

    public function generateCode()
    {
        return response()->json(Student::generateStudentCode());
    }
}
