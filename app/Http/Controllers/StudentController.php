<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
          $sdata=student::with('teacher')->orderBy('created_at', 'asc')->get();
         return view('student.index', compact('sdata'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       $teachers = Teacher::all();
    return view('student.create', compact('teachers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
         $request->validate([
        'name' => 'required|string|max:25|unique:students,name',
        'dob' => 'required|date', 
        'email' => 'required|email|unique:students,email',
        'teacher_id' => 'required|exists:teachers,id',
        ]);
        
        $data=Student::create([
            'name' => $request->name,
            'dob' => $request->dob,
            'email' => $request->email,
            'teacher_id' => $request->teacher_id,
        ]);
        // dd($data);
       
    return redirect()->route('students.index')->with('success', 'Student created!');
}


    

    /**
     * Display the specified resource.
     */
    public function show(student $student)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {   
       
        $teachers = Teacher::all();
        $sdata = Student::findOrFail($id);
        return view("student.edit",compact('sdata','teachers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, student $student)
    {
        
    $request->validate([
        'name' => 'required|string|max:25|unique:students,name,' . $student->id,
        'dob' => 'required|date', 
        'email' => 'required|email|unique:students,email,' . $student->id,
        'teacher_id' => 'required|exists:teachers,id',
    ]);
        
        $student->update([
            'name' => $request->name,
            'dob' => $request->dob,
            'email' => $request->email,
            'teacher_id' => $request->teacher_id,
        ]);
       
    return redirect()->route('students.index')->with('success', 'Data updated!');
}
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success',"data deleted successfully");
    }
}
