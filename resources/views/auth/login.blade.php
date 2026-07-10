<x-layout>
    <form action="/login" method="POST">
        @csrf

        <fieldset class="fieldset bg-base-200 border-base-300 rounded-box w-xs border p-6 mx-auto">

            <label class="label" for="email">Email</label>
            <input type="email" class="input @error('email') input-error @enderror" placeholder="Your Email" name="email" id="email" required />
            <x-forms.error name='email'></x-forms.error>

            <label class="label" for="password">Password</label>
            <input type="password" class="input @error('password') input-error @enderror" placeholder="Your Password" name="password" id="password" required autocomplete="new-password" />
            <x-forms.error name='password'></x-forms.error>

            <button class="btn btn-neutral mt-4">Login</button>

            <x-forms.error name='invalid_credentials'></x-forms.error>
        </fieldset>
    </form>
</x-layout>