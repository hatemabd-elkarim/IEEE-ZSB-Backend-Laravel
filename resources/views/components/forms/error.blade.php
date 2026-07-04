@props([
'name' => 'required',
])

@error($name)
    <p class="mt-2 text-sm/6 text-xs text-red-600">{{ $message }}</p>
@enderror