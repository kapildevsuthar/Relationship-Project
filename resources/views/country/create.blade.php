@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="text-center text-3xl font-bold underline">Create Country</h1>
    
    <form action="{{ route('country.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Country Name</label>
            <input type="text" name="cname" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Population</label>
            <input type="number" name="population" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Capital</label>
            <input type="text" name="capital" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Prime Minister Name</label>
            <input type="text" name="pname" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Prime Minister Age</label>
            <input type="number" name="age" class="form-control" required>
        </div>
       <div class="text-center">
    <button class="btn btn-success">Create</button>
</div>

    </form>
</div>
@endsection


