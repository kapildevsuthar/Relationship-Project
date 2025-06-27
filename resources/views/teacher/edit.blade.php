@extends('layouts.app')

@section('content')
<div class="container">
<h1 class="text-center bg-info bg-opacity-25 p-2 rounded">Edit Bio</h1>
    <form action="{{route('teachers.update',$teachersdata->id)  }}"
          method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="{{$teachersdata->name}}" class="form-control" required>
        </div>
                   
                   
        <div class="mb-3">
            <label for="email">Email</label>
            <input type="email" id="email" name="email"value="{{$teachersdata->email}}"  class="form-control" required>
        </div>
                 
        <div class="mb-3">
            <label for="subject">Subject</label>
            <input type="text"  id="subject" name="subject" value="{{$teachersdata->subject}}"  class="form-control" required>
                   
        </div>
                  
        <div class="mb-3">
            <label for="mob">Mobile</label>
            <input type="text" id="mob" name="mobile" value="{{$teachersdata->mobile}}"  class="form-control">
        </div>
                  
                 

        
      <div class="text-center">
    <button class="btn btn-success">Update</button>
</div>
        
    </form>
</div>
@endsection
