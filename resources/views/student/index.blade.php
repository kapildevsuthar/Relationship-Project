@extends('layouts.app')

@section('content')
<div class="container">
    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" >
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div  class="d-flex justify-content-between align-items-center mb-3 p-3 bg-info bg-opacity-25 rounded">
    <h1 class="m-0">Students Data</h1>
   <div class="d-flex gap-2">
    <a href="{{route('teachers.index')}}" class="btn btn-warning">Back to Teachers</a>
    <a href="{{ route('students.create') }}" class="btn btn-primary">Add Student</a>
   </div>
</div>
  
    <form method="POST" action="{{ route('students.create')}}" >

        <table class="table table-bordered table-striped">
           <thead class="table-primary text-white">
             <tr>
                <th>S.no</th>
                <th>Student name</th>
                <th>Student Email</th>
                <th>Student DOB</th>
                <th>Teacher</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
             @foreach($sdata as $student)
           
          
                <tr>
                    <td>{{$loop->iteration}}</td>
                    <td>{{ ucfirst($student->name) }}</td>
                    <td>{{ $student->email}} </td>
                    <td>{{ $student->dob }}</td>
                    <td>{{ $student->teacher->name }}</td>
                   
                    <td>
                         <a href="{{ route('students.edit', $student->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Do you realy want to delete?')">Delete</button>
                    </form></td>
                    
                    <tr>
           @endforeach
        </tbody>
        </table>
    </form>
    


</div>

@endsection