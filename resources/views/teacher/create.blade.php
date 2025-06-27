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


    <h1 class="text-center bg-info bg-opacity-25 p-2 rounded">Add The NewTeacher</h1>

    <form action="{{route('teachers.store')  }}"method="POST">
         
        @csrf
        <div class="mb-3">
            <label for="name">Name</label>
            <input type="text" id="name" maxlength="25" name="name" class="form-control" required>
                   
                   
        </div>
        <div class="mb-3">
            <label for="email">Email</label>
            <input type="email"  id="email" name="email"class="form-control" required>
                 
                  
        </div>
        <div class="mb-3">
            <label for="sub">Subject</label>
            <input type="text" id="sub" name="subject" maxlength="20" class="form-control" required>
                   
                  
        </div>
        <div class="mb-3">
            <label for="mob">Mobile</label>
            <input type="text"  id="mob" maxlength="10" name="mobile"class="form-control">
                  
                
        </div>
<div class="text-center">
        <button type="submit" class="btn btn-success">Save</button>
</div>
    </form>
</div>
@endsection
