<x-layout>
    <div class="card bg-neutral p-6">
        <h2 class="text-cyan-500 text-xl font-medium">Your Idea</h2>

        <div>
            <p class="text-white text-lg mt-2">
                {{ $idea->description }}
            </p>
        </div>

        <div class="mt-6">
            <form action="/ideas/{{ $idea->id }}/edit" method="GET" class="mt-6 inline mr-2">
                @csrf
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" data-test="edit-button">Edit</button>

            </form>

            <form action="/ideas/{{ $idea->id }}" method="POST" class="mt-6 inline ml-2">
                @csrf
                @method('DELETE')

                <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Delete</button>
            </form>
        </div>
    </div>
</x-layout>