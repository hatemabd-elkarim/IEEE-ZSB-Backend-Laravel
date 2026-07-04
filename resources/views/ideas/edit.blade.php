<x-layout>
    <form action="/ideas/{{ $idea->id }}" method="POST">
        @csrf
        @method('PATCH')

        <div class="col-span-full">
            <label for="idea" class="block text-sm/6 font-medium text-gray-700">
                Update your Idea
            </label>
        </div>

        <div class="mb-4">
            <textarea
                name="idea"
                id="idea"
                rows="4"
                class="block w-full rounded-md bg-white border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500"
                required>{{ $idea->description }}</textarea>

            <x-forms.error name="idea" />
        </div>

        <p class="mt-2 text-sm/6 text-gray-600">
            Write your idea here...
        </p>

        <button
            type="submit"
            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
            Update
        </button>
    </form>
</x-layout>