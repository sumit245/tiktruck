@props([
    'sender' => 'system',
    'time' => null,
])

<article {{ $attributes->class(['tt-ui-chat-bubble', 'tt-ui-chat-bubble--me' => $sender === 'me']) }}>
    <div class="tt-ui-chat-bubble__body">{{ $slot }}</div>
    @if(filled($time))
        <small class="tt-ui-chat-bubble__meta">{{ $time }}</small>
    @endif
</article>
