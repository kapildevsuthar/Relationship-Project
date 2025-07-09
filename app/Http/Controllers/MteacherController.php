<?php

namespace App\Http\Controllers;

use App\Models\Mteacher;
use App\Models\Classroom;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MteacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mteacherdata = Mteacher::with('classes')->get();
        return view('mteacher.index', compact('mteacherdata'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $classrooms = Classroom::all();
        return view('mteacher.create', compact('classrooms'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //    dd($request->all());
        $request->validate([
            'name' => 'required|string|min:3|max:20',
            'subject' => 'required|string|min:3|max:50',
            'experience' => 'nullable|string|min:0|max:30',
            'availability' => 'required',
            'classrooms' => 'nullable|array',
            'classrooms.*' => 'exists:classrooms,id',
        ]);

        $teacher = MTeacher::create([

            'name' => $request['name'],
            'subject' => $request['subject'],
            'experience' => $request['experience'],
            'availability' => $request['availability'],


            // 'classroom'=> $request['classroom']
        ]);
        // dd($teacher);
        $teacher->classes()->attach($request['classrooms']);
        //   dd($request['classrooms']);
        return redirect()->route('mteacher.index');
    }




    /**
     * Display the specified resource.
     */
    public function show(Mteacher $mteacher)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {

        $mteacher = Mteacher::with('classes')->findOrFail($id);
        $classrooms = Classroom::all();
        return view('Mteacher.edit', compact('mteacher', 'classrooms'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mteacher $mteacher)
    {
        $request->validate([
            'name' => 'required|string|min:3|max:20',
            'subject' => 'required|string|min:3|max:50',
            'experience' => 'nullable|integer|min:0|max:30',
            'availability' => 'required',
            'classrooms' => 'nullable|array',
            'classrooms.*' => 'exists:classrooms,id',
        ]);


        $mteacher->update([
            'name' => $request->name,
            'subject' => $request->subject,
            'experience' => $request->experience,
            'availability' => $request->availability,
        ]);


        $mteacher->classes()->sync($request->classrooms);

        return redirect()->route('mteacher.index')->with('success', 'Data updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mteacher $mteacher)
    {
        $mteacher->classes()->detach();    // detach() not mandatory id keys in cascade but is good for prectice 
        $mteacher->delete();
        return redirect()->route('mteacher.index')->with('success', 'teacher record deleted successfully');
    }
}
