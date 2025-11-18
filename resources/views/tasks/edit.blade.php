<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Task
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('tasks.update', $task->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Title --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-2" for="title">Title</label>
                        <input type="text" name="title" id="title" value="{{ old('title', $task->title) }}" class="w-full border border-gray-300 p-2 rounded">
                        @error('title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    {{-- Description --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-2" for="description">Description</label>
                        <textarea name="description" id="description" class="w-full border border-gray-300 p-2 rounded">{{ old('description', $task->description) }}</textarea>
                        @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    {{-- Status --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-2" for="status_id">Status</label>
                        <select name="status_id" id="status_id" class="w-full border border-gray-300 p-2 rounded">
                            @foreach($statuses as $status)
                                <option value="{{ $status->id }}" {{ $task->status_id == $status->id ? 'selected' : '' }}>
                                    {{ $status->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('status_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    {{-- Tags --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-2" for="tags">Tags</label>
                        <select name="tags[]" id="tags" multiple class="w-full border border-gray-300 p-2 rounded">
                            @foreach($tags as $tag)
                                <option value="{{ $tag->id }}" {{ in_array($tag->id, $task->tags->pluck('id')->toArray()) ? 'selected' : '' }}>
                                    {{ $tag->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('tags') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex space-x-2">
                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Save</button>
                        <a href="{{ route('tasks.index') }}" class="bg-gray-300 px-4 py-2 rounded hover:bg-gray-400">Cancel</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
