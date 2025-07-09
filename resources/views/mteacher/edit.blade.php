 @vite('resources/css/app.css')



<div class="container mx-auto">
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
        </ul>
    </div>
@endif
    <div  class="bg-blue-500 px-6 py-4 text-white">
    <h1 class="text-2xl font-bold text-gray-800 mb-4">Edit Mteachers</h1>
    
 </div>

    
    <form method="POST" action="{{ route('mteacher.update', $mteacher->id) }}">

        @csrf
        @method('put')
       <div class="space-y-4">
  
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700">Teacher Name</label>
        <input type="text" name="name" minlength="3" maxlength="20" value={{$mteacher->name}} id="name" required
               class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>

  
    <div>
        <label for="subject" class="block text-sm font-medium text-gray-700">Subject</label>
        <input type="text" name="subject" minlength="4" maxlength="9" value={{$mteacher->subject}}  id="subject" required
               class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>

  
    <div>
        <label for="experience" class="block text-sm font-medium text-gray-700">Experience</label>
        <input type="text" name="experience" minlength="4" maxlength="8" value={{$mteacher->experience}}  id="experience" required
               class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
   <div class="mb-4">
    <label for="classroom" class="block text-sm font-medium text-gray-700">Select Classrooms</label>

   <select name="classrooms[]" multiple>
    @foreach ($classrooms as $classroom)
        <option value="{{ $classroom->id }}"
            @if($mteacher->classes->contains($classroom->id)) selected @endif>

            Class {{ $classroom->class }} - Section {{ $classroom->section }}
        </option>
    @endforeach
</select>


    


   <div>
    <label for="availability" class="block text-sm font-medium text-gray-700">Teacher Availability</label>
    <select name="availability" id="availability" required
            class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring focus:border-blue-500">
        <option value="available">Available</option>
        <option value="unavailable">Unavailable</option>
    </select>
</div>


   <div class="space-y-4 text-center mt-6">
    <button class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700 transition">
        Save
    </button>
</div>

    </form>
</div>




