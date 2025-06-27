<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teachersdata=Teacher::all();
        return view('teacher.index',compact('teachersdata'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('teacher.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
   $teacher=teacher::all();
         $request->validate([
        'name' =>  'required|string|max:25|unique:teachers,name,',
        'email' => 'required|email|unique:teachers,email,',
        'subject' =>  'required|string|max:25',
         'mobile' => 'required|digits:10',
    ]);

    $teacher = Teacher::create([
        'name' => $request->name,
        'email' => $request->email,
        'subject' => $request->subject,
        'mobile' => $request->mobile,
    ]);
       return redirect()->route('teachers.index')->with('success', 'data saved');
         
    }

    /**
     * Display the specified resource.
     */
    public function show(teacher $teacher)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        
       $teachersdata = Teacher::with('students')->findOrFail($id);
       return view('teacher.edit',compact('teachersdata'));
       
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, teacher $teacher)
    
        
    {
       

         $request->validate([
        'name' => 'required|string|max:25|unique:teachers,name,' . $teacher->id,
        'email' => 'required|email|unique:teachers,email,' . $teacher->id,
        'subject' => 'required',
         'mobile' => 'required|digits:10'
,
    ]);

    $teacher->update([
        'name' => $request->name,
        'email' => $request->email,
        'subject' => $request->subject,
        'mobile' => $request->mobile,
    ]);
       return redirect()->route('teachers.index')->with('success', 'data updated');
         
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(teacher $teacher)
    {
        
        $teacher->delete();
         return redirect()->route('teachers.index')->with('success', 'Data deleted');
    }
}
