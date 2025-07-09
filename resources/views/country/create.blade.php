@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="text-center text-3xl font-bold underline">Create Country</h1>
    
    <form action="{{ route('country.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Country Name</label>
            <input type="text" name="cname" minlength="4" maxlength="15" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Population</label>
            <input type="number" name="population" min="1" max="100000000" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Capital</label>
            <input type="text" name="capital" minlength="3" maxlength="15" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Prime Minister Name</label>
            <input type="text" name="pname" minlength="5" maxlength="20" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Prime Minister Age</label>
            <input type="number" name="age" min="35" max="80" class="form-control" required>
        </div>
       <div class="text-center">
    <button class="btn btn-success">Create</button>
</div>

    </form>
</div>
@endsection


