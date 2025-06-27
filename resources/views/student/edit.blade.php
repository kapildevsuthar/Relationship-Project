@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="text-center">Add Students</h1>
    <form action="{{ route('students.update', $sdata->id) }}" method="POST">
    @csrf
    @method('PUT')

        <div class="mb-3">
            <label for=name>Student Name</label>
            <input type="text" value="{{$sdata->name}}" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Student DOB</label>
            <input type="date" value="{{$sdata->dob}}" name="dob" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="text" value="{{$sdata->email}}" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
    <label>Teacher</label>
    <select name="teacher_id" class="form-control" >
        <option value="">Select Teacher</option>
        @foreach($teachers as $teacher)
           <option value="{{ $teacher->id }}"
    {{ $sdata->teacher_id == $teacher->id ? 'selected' : '' }}>
    {{ $teacher->name }} ({{ strtoupper($teacher->subject) }})
</option>

        @endforeach
    </select>
</div>
        
       <div class="text-center">
    <button class="btn btn-success">Update</button>
</div>

    </form>
</div>
@endsection


