<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Your Tasks') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">

            @if ($tasks->hasPages())
                <div>
                    {{ $tasks->links() }}
                </div>
            @endif
                <form method="GET" class="flex items-center space-x-2">
                    <label for="perPage" class="text-sm text-gray-700">Tasks per page:</label>
                    <select name="perPage" id="perPage" class="w-30" onchange="this.form.submit()" class="border rounded px-2 py-1">
                        @foreach([5, 10, 20, 50] as $count)
                            <option value="{{ $count }}" @selected($perPage == $count)>{{ $count }}</option>
                        @endforeach
                    </select>
                </form>

            @forelse($tasks as $task)
                <div class="bg-white shadow-sm rounded-lg p-4 flex justify-between items-center mb-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">{{ $task->title }}</h3>
                        <p class="text-gray-600">{{ $task->description }}</p>

                        <div class="mt-1 flex space-x-2">
                <span
                    class="text-sm px-2 py-1 rounded {{ $task->status->name === 'done' ? 'bg-green-200 text-green-800' : ($task->status->name === 'in_progress' ? 'bg-yellow-200 text-yellow-800' : 'bg-gray-200 text-gray-800') }}">
                    {{ $task->status->name }}
                </span>

                            @foreach($task->tags as $tag)
                                <span
                                    class="text-sm bg-blue-100 text-blue-800 px-2 py-1 rounded">{{ $tag->name }}</span>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex space-x-2">
                        <a href="{{ route('tasks.edit', $task->id) }}" class="text-blue-500 hover:underline">Edit</a>

                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this task?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:underline">Delete</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        {{ __("You have no tasks yet.") }}
                    </div>
                </div>
            @endforelse

                @if ($tasks->hasPages())
                    <div>
                        {{ $tasks->links() }}
                    </div>
                @endif
        </div>
    </div>

</x-app-layout>
