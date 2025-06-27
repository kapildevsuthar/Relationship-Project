@extends('layouts.app')

@section('content')
<div class="container">
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
        </ul>
    </div>
@endif
    <div  class="d-flex justify-content-between align-items-center mb-3 p-3 bg-info bg-opacity-25 rounded">
    <h1 class="m-0">Add Students</h1>
   
</div>
    
    <form method="POST" action="{{ route('students.store') }}">
        @csrf
        <div class="mb-3">
            <label for=name>Student Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Student DOB</label>
            <input type="date" name="dob" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="text" name="email" class="form-control" required>
        </div>
        
        <div class="mb-3">
        <label>Teacher</label>
        <select name="teacher_id" class="form-control" >
        <option value="">Select Teacher</option>
        @foreach($teachers as $teacher)
            <option value="{{ $teacher->id}}"
                {{ old('teacher_id') == $teacher->id ? 'selected' : '' }}>
               {{ $teacher->name }} ({{strtoupper($teacher->subject) }})
            </option>
        @endforeach
    </select>
</div>
        
       <div class="text-center">
    <button class="btn btn-success">Create</button>
</div>

    </form>
</div>
@endsection


