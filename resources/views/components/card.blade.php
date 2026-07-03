<!--
    usually, ids and classes are passed as attributes to the component, 
    and can be accessed using $attributes variable
    (which is an instance of Illuminate\View\ComponentAttributeBag)
    and can be merged with the default classes using merge() method
-->

<div {{ $attributes->merge(['class' => 'card']) }}>
    {{ $slot }}
</div>