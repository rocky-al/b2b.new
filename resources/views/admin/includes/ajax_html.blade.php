@if ($type == 'designer')

    <option value="">--Select Option--</option>
    @foreach ($data as $item)
        <option value="{{ $item['id'] }}" data-class="selectedOption">
            {{ $item['name'] }}
        </option>
    @endforeach

@endif
