<x-layout>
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

    <form action="/ideas/create" method="GET" class="mt-6">
        @csrf
        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">New Idea</button>
    </form>
</x-layout>