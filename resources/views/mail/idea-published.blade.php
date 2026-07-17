<x-mail::message>
# Hello there

You have published a new idea.

<x-mail::button :url="url('/ideas/' . $idea->id)">
Read it
</x-mail::button>

Thanks,<br>
</x-mail::message>
