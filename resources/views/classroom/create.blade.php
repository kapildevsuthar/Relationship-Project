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
    <h1 class="text-2xl font-bold text-gray-800 mb-4">Classrooms Details</h1>
    
 </div>

    
    <form method="POST" action="{{ route('classroom.store') }}">
        @csrf
       <div class="space-y-4">
  
    <div>
        <label for="class" class="block text-sm font-medium text-gray-700"> Class</label>
        <input type="text" minlength="3" maxlength="4"  name="class" id="class" required
               class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>

  
    <div>
        <label for="roomnumber" class="block text-sm font-medium text-gray-700">RoomNumber</label>
        <input type="number" name="roomnumber" min="1" max="50" id="roomnumber" required
               class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>

  
    <div>
        <label for="section" class="block text-sm font-medium text-gray-700">Section</label>
        <input type="text" name="section"  minlength="2" maxlength="5" id="section" required
               class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    

  
   <div class="space-y-4 text-center mt-6">
    <button class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700 transition">
        Save
    </button>
</div>

    </form>
</div>




