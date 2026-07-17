<x-layout>
    <form action="/ideas/{{ $idea->id }}" method="POST">
        @csrf
        @method('PATCH')

        <div class="col-span-full mb-2">
            <label for="idea" class="block font-bold text-cyan-500 text-xl">Update your Idea</label>
        </div>

        <div class="mb-4">
            <textarea
                name="idea"
                id="idea"
                rows="4"
                class="textarea w-full @error('idea') textarea-error @enderror"
                required
                data-test="description-field"
                >{{ $idea->description }}
            </textarea>

            <x-forms.error name="idea" />

        </div>
        <button
            type="submit"
            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" 
            data-test="update-button">
            Update
        </button>
    </form>
</x-layout>