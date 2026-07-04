<x-layout>
    <div class="mt-6 text-lg text-gray-500">
        <h2 class="font-bold">Your idea</h2>

        <div class="mt-6">
        {{ $idea->description }}
        </div>

    <form action="/ideas/{{ $idea->id }}/edit" method="GET" class="mt-6 inline">
        @csrf
        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Edit</button>

    </form>

    <form action="/ideas/{{ $idea->id }}" method="POST" class="mt-6 inline">
        @csrf
        @method('DELETE')

        <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Delete</button>
    </form>
</x-layout>