{{-- Reusable Lucide Icon Picker (searchable Select2 with live icon preview) --}}
@props([
    'name',
    'value' => '',
    'required' => false,
    'id' => null,
])

@php
    $icons = config('icons', []);
    $selectId = $id ?: 'icon_' . preg_replace('/[^a-zA-Z0-9_]+/', '_', $name);
@endphp

<div class="at-filter-field">
    <select name="{{ $name }}"
            id="{{ $selectId }}"
            class="form-select"
            data-icon-picker
            data-value="{{ $value }}"
            {{ $required ? 'required' : '' }}>
        <option value="">-- Select Icon --</option>
        @foreach($icons as $key => $label)
            <option value="{{ $key }}" {{ $value === $key ? 'selected' : '' }}>
                {{ $label }} ({{ $key }})
            </option>
        @endforeach
        @if($value !== '' && !array_key_exists($value, $icons))
            <option value="{{ $value }}" selected>{{ $value }} (custom)</option>
        @endif
    </select>
</div>
