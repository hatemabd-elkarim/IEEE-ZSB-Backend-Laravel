<x-layout title="Welcome">
    <h1>
        {{ $greeting }}, {{ $person }}! 
        <!-- blade syntax for echoing variables similar to  echo $greeting . ', ' . $person . '!' in php -->
    </h1>

    <x-card class="max-w-7xl">
        <p>Placeholder for a card object</p>
    </x-card>
</x-layout>