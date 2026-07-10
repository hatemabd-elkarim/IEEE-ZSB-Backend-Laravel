<x-layout>
    <form action="/ideas" method="POST">
        @csrf
        <div class="col-span-full mb-2">
            <label for="idea" class="block text-sm/6 font-bold text-cyan-500 text-xl">New Idea</label>
        </div>

        <div class="mb-6">
            <textarea name="idea" id="idea" rows="4" class="textarea w-full @error('idea') textarea-error @enderror" placeholder="Write your thoughts here..." required></textarea>

            <x-forms.error name="idea" />
        </div>

        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Submit</button>

    </form>
</x-layout>