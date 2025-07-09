@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="text-center mb-4">Edit Country</h1>

    <form action="{{ route('country.update', $country->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Country Name</label>
            <input type="text" name="cname" minlength="4" maxlength="15" value="{{ $country->cname }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Population</label>
            <input type="number" name="population" min="1" max="100000000"  value="{{ $country->population }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Capital</label>
            <input type="text" name="capital" minlength="3" maxlength="15" value="{{ $country->capital }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Prime Minister Name</label>
            <input type="text" name="pname"  minlength="5" maxlength="20" value="{{ $country->primeMinister->pname ?? '' }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Prime Minister Age</label>
            <input type="number" name="age"  min="35" max="80" value="{{ $country->primeMinister->age ?? '' }}" class="form-control" required>
        </div>
       <div class="text-center">
        <button class="btn btn-primary">Update</button>
       </div>
    </form>
</div>
@endsection
