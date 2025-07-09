@extends('layouts.app')

@section('content')
<div class="container">
   
    <a href="{{ route('country.create') }}" class="btn btn-primary mb-3">Add NewCountry</a>
@if (session('success'))
    <div  id="success-alert" class="alert alert-success alert-dismissible fade show" >
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
    

    <table class="table table-bordered table-stripped">
        <thead class="table-primary">
            <tr>
                <th>S.NO</th>
                <th>Country Name</th>
                <th>Population   <small class="color-red">cr*</small></th>
                <th>Capital</th>
                <th>Prime Minister</th>
                <th> Primeminister Age</th>
                <th colspan="2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($countries as $country)
           
          
                <tr>
                    <td>{{$loop->iteration}}</td>
                    <td>{{ $country->cname }}</td>
                    <td>{{ $country->population }} </td>
                    <td>{{ $country->capital }}</td>
                    <td>{{ $country->primeMinister->pname??"" }}</td>
                    <td>{{ $country->primeMinister->age??""}}</td>

                    <td>
                       
                        <a href="{{ route('country.edit', $country->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    </td>
                    <td>
                        <form action="{{ route('country.destroy', $country->id) }}" method="POST" >
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                         </td>
                </tr>
                  @endforeach
             </tbody>
        </table>
</div>
<script>
    setTimeout(function () {
        const alertBox = document.getElementById('success-alert');
        if (alertBox) {
            alertBox.style.display = 'none';
        }
    }, 3000);
</script>
@endsection
