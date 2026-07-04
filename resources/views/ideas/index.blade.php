<x-layout>
    <form action="/ideas" method="POST">
        @csrf
        <div class="col-span-full">
            <label for="idea" class="block text-sm/6 font-medium text-gray-700">New Idea</label>
        </div>

        <div class="mb-4">
            <textarea name="idea" id="idea" rows="4" class="block w-full rounded-md bg-white border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" required></textarea>
        </div>

        <p class="mt-2 text-sm/6 text-gray-600">Write your idea here...</p>
        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Submit</button>

    </form>


    @if($ideas->isNotEmpty()) {{-- ideas is passed as a collection --}}
    <div class="mt-6 text-gray-500">
        <h2 class="font-bold">Your ideas</h2>

        <ul class="mt-6">
            @foreach($ideas as $idea)
            <li class="mb-2">
                <a href="/ideas/{{ $idea->id }}" class="block p-4 bg-gray-100 rounded hover:bg-gray-200">
                    {{ $idea->description }}
                </a>
            </li>
            @endforeach
        </ul>
    </div>
    @endif
</x-layout>