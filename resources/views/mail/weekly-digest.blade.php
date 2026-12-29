<x-mail::message>
# Something new for this week

@foreach ($artists as $artist)
**{{ $artist['name'] }}**: because you listen to {{ implode(', ', $artist['because']) }}

@endforeach
@if ($forgotten)
## Remember {{ $forgotten['name'] }}?

You have played them {{ number_format($forgotten['playcount']) }} times, but not in the last three months.
@endif

<x-mail::button :url="route('discover')">
See more
</x-mail::button>

To stop these emails, untick "Weekly email" on your [profile]({{ route('profile.edit') }}).
</x-mail::message>
