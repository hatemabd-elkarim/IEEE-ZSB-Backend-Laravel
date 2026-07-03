/*
    usually, ids and classes are passed as attributes to the component, 
    and can be accessed using $attributes variable
*/

<div {{ $attributes->merge(['class' => 'card']) }}>
    {{ $slot }}
</div>