<x-layout title="Welcome">
    <h1>
        {{ $greeting }}, {{ $person }}!
        <!-- blade syntax for echoing variables similar to  echo $greeting . ', ' . $person . '!' in php -->
    </h1>

    <x-card class="max-w-7xl">
        <p>Placeholder for a card object</p>
    </x-card>

    @if($ideas->isNotEmpty()) {{-- ideas is passed as a collection --}}
    <div class="mt-6 text-gray-500">
        <h2 class="font-bold">Your ideas</h2>

        <ul class="mt-6">
            @foreach($ideas as $idea)
            <li class="mb-2">{{ $idea->description }}</li>
            @endforeach
        </ul>
    </div>
    @endif
</x-layout>

{{--
    Blade components are prefixed with x- and are used to include reusable components in the view

    Blade directives are prefixed with @ symbol, and are used for control structures, loops, etc.

    Examples of blade directives:

    @dump($variable) - dumps the variable to the browser console
    @dd($variable) - dumps the variable and stops the execution of the script

    @if($condition) - if statement
    @elseif($condition) - else if statement
    @else - else statement
    @endif - end of if statement

    @unless($condition) - unless statement (opposite of if)

    @foreach($array as $item) - foreach loop
    @endforeach - end of foreach loop

    @forelse($array as $item) - foreach loop with else statement
    @empty - else statement for forelse loop
    @endforelse - end of forelse loop

    @auth - checks if the user is authenticated
    @guest - checks if the user is a guest (not authenticated)
    
    @can('permission') - checks if the user has the given permission
    @endcan - end of can directive
--}}