@props([
    'columns' => [],
    'rows' => [],
    'caption' => null,
])

<div {{ $attributes->class('tt-ui-table-wrap') }}>
    <table class="tt-ui-table">
        @if(filled($caption))
            <caption>{{ $caption }}</caption>
        @endif
        <thead>
            <tr>
                @foreach ($columns as $column)
                    <th>{{ $column }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $row)
                <tr>
                    @foreach ($row as $cell)
                        <td>{{ $cell }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($columns) }}">No records found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
