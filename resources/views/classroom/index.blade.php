@vite('resources/css/app.css')

<div class="container mx-auto">
     @if (session('success'))
    <div  id="success-alert" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
        <strong class="font-bold"></strong>
        <span class="block sm:inline">{{ session('success') }}</span>
    </div>
@endif

    <div class="bg-blue-500 px-6 py-4 text-white mb-4">
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold">Classrooms Details</h1>
            <div class="flex gap-3">
                <a href="{{ route('mteacher.index') }}"
                    class="bg-white text-blue-600 hover:bg-blue-100 font-semibold px-4 py-2 rounded shadow">
                    Back To Teachers    
                </a>
                <a href="{{ route('classroom.create') }}" class="bg-white text-blue-600 hover:bg-blue-100 font-semibold px-4 py-2 rounded shadow">
                   add Classrooms
                </a>
            </div>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-300 text-sm text-left">
            <thead class="bg-gray-500 text-white">
                <tr>
                    <th class="px-4 py-2 border">S.No</th>
                    <th class="px-4 py-2 border">Class</th>  
                    <th class="px-4 py-2 border">Room Number</th>
                    <th class="px-4 py-2 border">Section</th>
                    <th class="px-4 py-2 border">Teachers</th>
                    <th class="px-4 py-2 border">Actions</th>
                   
                   
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">
                @foreach($classdata as $clsdata)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2">{{ $loop->iteration }}</td>
                        <td class="px-4 py-2">{{ ucfirst($clsdata->class) }}</td>
                        <td class="px-4 py-2">{{ ucfirst($clsdata->roomnumber) }}</td>
                        <td class="px-4 py-2">{{ $clsdata->section}}</td>
                          <td class="px-4 py-2">
                            @if($clsdata->mteachers->count())
                                @foreach($clsdata->mteachers as $teacher)
                                    <span class="inline-block bg-gray-200 text-gray-800 text-xs rounded px-2 py-1 mr-1">
                                        {{ $teacher->name }}-{{$teacher->subject}}
                                    </span>
                                @endforeach
                            @else
                                <span class="text-red-500 text-xs">Teacher N/A</span>
                            @endif
                        </td>
                        
                       
                        <td class="px-4 py-2 flex gap-2">
                            <a href="{{ route('classroom.edit', $clsdata->id) }}" class="bg-yellow-400 hover:bg-yellow-500 text-white text-xs font-medium px-3 py-1 rounded">
                                Edit
                            </a>
                            <form action="{{ route('classroom.destroy', $clsdata->id) }}" method="POST" onclick="return confirm('Do you really want to delete?')" class="inline">
                                @csrf 
                                @method('DELETE')
                                <button class="bg-red-500 hover:bg-red-600 text-white text-xs font-medium px-3 py-1 rounded">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<script>
    setTimeout(function () {
        const alertBox = document.getElementById('success-alert');
        if (alertBox) {
            alertBox.style.display = 'none';
        }
    }, 3000);
</script>

