@props([
    'steps' => [],
    'current' => 1,
])

<ol {{ $attributes->class('tt-ui-stepper') }}>
    @foreach($steps as $index => $step)
        @php $stepIndex = $index + 1; @endphp
        <li class="{{ $stepIndex <= $current ? 'is-done' : '' }}">
            <span class="tt-ui-number">{{ $stepIndex }}</span>
            <p>{{ $step }}</p>
        </li>
    @endforeach
</ol>
