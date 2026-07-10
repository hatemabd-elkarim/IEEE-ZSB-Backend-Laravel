<x-layout>
    @if($ideas->isNotEmpty()) {{-- ideas is passed as a collection --}}
    <div class="text-gray-500">
        <h2 class="text-cyan-500 text-xl font-bold">Your ideas</h2>

        <ul class="mt-4 grid grid-cols-2 gap-x-6 gap-y-4">
            @foreach($ideas as $idea)
            <x-idea-card href="/ideas/{{ $idea->id }}">
                {{ $idea->description }}
            </x-idea-card>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="/ideas/create" method="GET" class="mt-6">
        @csrf
        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">New Idea</button>
    </form>
</x-layout>