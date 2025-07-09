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
    <h1 class="text-2xl font-bold text-gray-800 mb-4">Add Mteachers</h1>
    
 </div>

    
    <form method="POST" action="{{ route('mteacher.store') }}">
        @csrf
       <div class="space-y-4">
  
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700">Teacher Name</label>
        <input type="text" name="name" minlength="3" maxlength="20" id="name" required
               class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>

  
    <div>
        <label for="subject" class="block text-sm font-medium text-gray-700">Subject</label>
        <input type="text" name="subject" minlength="4" maxlength="50" id="subject" required
               class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>

  
    <div>
        <label for="experience" class="block text-sm font-medium text-gray-700">Experience</label>
        <input type="text" name="experience" minlength="0" maxlength="30" id="experience" required
               class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
   <div class="mb-4">
    <label for="classroom" class="block text-sm font-medium text-gray-700">Select Classrooms</label>

   <select name="classrooms[]" id="classroom" multiple
    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm text-green-600 focus:ring focus:border-blue-500">
    @foreach ($classrooms as $classroom)
       <option value="{{ $classroom->id }}">
    Class {{ $classroom->class }} - Section {{ $classroom->section }} (Room {{ $classroom->roomnumber }})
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




