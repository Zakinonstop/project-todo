<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My ToDo List</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex justify-center items-start p-6">

    <div class="w-full max-w-lg">
        <h1 class="text-3xl font-bold text-center mb-6 text-gray-800">My ToDo List</h1>

        <!-- Form Add Task -->
        <form method="POST" action="{{ route('todos.store') }}" class="mb-6 flex gap-2">
            @csrf
            <input type="text" name="title" placeholder="Add new task" 
                class="flex-1 p-3 rounded shadow border focus:outline-none focus:ring-2 focus:ring-blue-400">
            <button type="submit" 
                class="bg-blue-500 text-white px-4 py-2 rounded shadow hover:bg-blue-600 transition">Add</button>
        </form>
        <br>
        <!-- Tasks List -->
        <div class="space-y-3">
            @foreach($todos as $todo)
                <div class="flex justify-between items-center p-4 bg-white rounded shadow hover:shadow-lg transition
                    @if($todo->is_done) bg-green-50 line-through text-gray-400 @endif">
                    <span>{{ $todo->title }}</span>
                    <form method="POST" action="{{ route('todos.toggle', $todo->id) }}">
                        @csrf
                        <button type="submit"
                            class="px-3 py-1 rounded text-white font-semibold
                                @if($todo->is_done) bg-yellow-400 hover:bg-yellow-500 @else bg-green-500 hover:bg-green-600 @endif
                                transition">
                            @if($todo->is_done) Undo @else Done @endif
                        </button>
                    </form>
                </div>
            @endforeach

            {{ $todos->links()}}
        </div>
    </div>

</body>
</html>
