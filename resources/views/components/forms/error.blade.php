@props([
'name' => 'required',
])

@error($name)
    <p class="mt-2 text-error text-xs">{{ $message }}</p>
@enderror