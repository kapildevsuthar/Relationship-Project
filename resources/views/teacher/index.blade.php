@extends('layouts.app')

@section('content')
<div class="container">
    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" >
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
<div class="d-flex justify-content-between align-items-center mb-3 p-3 bg-info bg-opacity-25 rounded">
    <h1 class="m-0">Teachers Data</h1>
    
    <div class="d-flex gap-2">
        <a href="{{ route('students.index') }}" class="btn btn-warning">Back to Student</a>
        <a href="{{ route('teachers.create') }}" class="btn btn-primary">Add Teacher</a>
    </div>
</div>

    <table class="table table-bordered table-striped">
        <thead class="table-primary  text-white">
            <tr>
                <th>S.No</th>
                <th>Teachers Name</th>
                <th>Email</th>
                <th>Subject</th>
                <th>Mobile Number</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($teachersdata as $teacher)
            <tr>
                <td>{{ $loop->iteration}}</td>
                <td>{{ ucfirst( $teacher->name) }}</td>
                <td>{{ $teacher->email }}</td>
                <td>{{ ucfirst($teacher->subject) }}</td>
                <td>{{ $teacher->mobile }}</td>
                <td>
                    
                    <a href="{{ route('teachers.edit', $teacher->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('teachers.destroy', $teacher->id) }}" method="POST" class="d-inline">
                        @csrf 
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Do you really want to delete?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
