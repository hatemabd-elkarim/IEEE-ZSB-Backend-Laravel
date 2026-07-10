<x-layout>
    <form action="/register" method="POST">
        @csrf
        
        <fieldset class="fieldset bg-base-200 border-base-300 rounded-box w-xs border p-6 mx-auto">

            <label class="label" for="name">Name</label>
            <input class="input" placeholder="Your name" name="name" id="name" required />


            <label class="label" for="email">Email</label>
            <input type="email" class="input" placeholder="Your Email" name="email" id="email" required />

            <label class="label" for="password">Password</label>
            <input type="password" class="input" placeholder="Your Password" name="password" id="password" required autocomplete="new-password" />

            <button class="btn btn-neutral mt-4">Register</button>
        </fieldset>
    </form>
</x-layout>