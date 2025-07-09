<?php

namespace App\Http\Controllers;

use App\Models\Mteacher;
use App\Models\Classroom;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ClassroomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $classdata=classroom::all();
        return view('classroom.index',compact('classdata'));
    }

    /**
     * Show the form for creating a new resource.
     */
  public function create()
{
    $teachers = Mteacher::all();
    return view('classroom.create', compact('teachers'));
}


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
 
        // dd($request->all());
        $request->validate([
        'class' => 'required|string|max:255',
        'roomnumber' => 'required|string|max:100',
        'section' => 'required|string|max:20',
        'mteachers' => 'nullable|array',
        'mteachers.*' => 'exists:mteachers,id',
       
    ]);

     $classroom=Classroom::create([
        
        'class' => $request['class'],
        'roomnumber' => $request['roomnumber'],
        'section' => $request['section'],
       
    ]);
if ($request->has('mteachers')) {
    $classroom->mteachers()->attach($request['mteachers']);  // the attech method here use for attech the data in pivot table 
}

 
       
    return redirect()->route('classroom.index')->with('success','class added successfully');
    } 

    /**
     * Display the specified resource.
     */
    public function show(Classroom $classroom)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
{
    $clsdata = Classroom::with('mteachers')->findOrFail($id); 
        $teachers = Mteacher::all(); 
    return view('classroom.edit', compact('clsdata', 'teachers'));
}


    /**
     * Update the specified resource in storage.
     */
  public function update(Request $request, Classroom $classroom)
{
    $request->validate([
        'class' => 'required',
        'roomnumber' => 'required',
        'section' => 'required',
    ]);

    $classroom->update([
        'class' => $request->class,
        'roomnumber' => $request->roomnumber,
        'section' => $request->section,
    ]);

   
    if ($request->has('mteachers')) {
        $classroom->mteachers()->sync($request->mteachers); // in this sync fun. is removing the older data and add new data 
        }

    return redirect()->route('classroom.index')->with('success', 'Classroom  data updated successfully.');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Classroom $classroom)
    { 
         $classroom->mteachers()->detach(); // detach() not mandatory id keys in cascade but is good for prectice 
       $classroom->delete();
       return redirect()->route('classroom.index')->with('success','classroom  record deleted successfully');

       
    }
}
