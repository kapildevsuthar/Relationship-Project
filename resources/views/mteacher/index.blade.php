@vite('resources/css/app.css')

<div class="container mx-auto">
   @if (session('success'))
    <div id="success-alert" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
        <strong class="font-bold"></strong>
        <span class="block sm:inline">{{ session('success') }}</span>
    </div>
@endif


    <div class="bg-blue-500 px-6 py-4 text-white mb-4">
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold">Mteachers Info</h1>
            <div class="flex gap-3">
                <a href="{{ route('classroom.index') }}" class="bg-white text-blue-600 hover:bg-blue-100 font-semibold px-4 py-2 rounded shadow">
                     Back To Classrooms
                </a>
                <a href="{{ route('mteacher.create') }}"
                    class="bg-white text-blue-600 hover:bg-blue-100 font-semibold px-4 py-2 rounded shadow">
                    Add Teacher
                </a>
            </div>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-300 text-sm text-left">
            <thead class="bg-gray-500 text-white">
                <tr>
                    <th class="px-4 py-2 border">S.No</th>
                    <th class="px-4 py-2 border">Teachers Name</th>
                    <th class="px-4 py-2 border">Subject</th>
                    <th class="px-4 py-2 border">Experience</th>
                    <th class="px-4 py-2 border">Class and Section</th>
                    <th class="px-4 py-2 border">Availability</th>
                    <th class="px-4 py-2 border">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">
                @foreach ($mteacherdata as $mteacher)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2">{{ $loop->iteration }}</td>
                        <td class="px-4 py-2">{{ ucfirst($mteacher->name) }}</td>
                        <td class="px-4 py-2">{{ ucfirst($mteacher->subject) }}</td>
                        <td class="px-4 py-2">{{ $mteacher->experience }}</td>
                        <td class="px-4 py-2">
                            @foreach ($mteacher->classes as $classroom)
                                <span class="inline-block bg-gray-200 px-2 py-1 rounded mr-1">
                                    {{ $classroom->class }} - {{ $classroom->section }}
                                </span>
                            @endforeach
                        </td>

                        <td class="px-4 py-2">
                            @if ($mteacher->availability === 'available')
                                <span class="text-green-600 font-semibold">Available</span>
                            @else
                                <span class="text-red-500 font-semibold">Unavailable</span>
                            @endif

                        </td>
                        <td class="px-4 py-2 flex gap-2">
                            <a href="{{ route('mteacher.edit', $mteacher->id) }}"
                                class="bg-yellow-400 hover:bg-yellow-500 text-white text-xs font-medium px-3 py-1 rounded">
                                Edit
                            </a>
                            <form action="{{ route('mteacher.destroy', $mteacher->id) }}" method="POST"
                                onsubmit="return confirm('Do you really want to delete?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button
                                    class="bg-red-500 hover:bg-red-600 text-white text-xs font-medium px-3 py-1 rounded">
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
