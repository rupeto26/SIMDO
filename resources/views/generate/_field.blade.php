@php
    $options = $placeholder->tipe->value === 'dropdown' ? $dynamicFormService->datasourceOptions($placeholder->datasource) : [];
@endphp

@switch($placeholder->tipe->value)
    @case('textarea')
        <textarea name="{{ $name }}" class="form-control" rows="3" {{ $placeholder->required ? 'required' : '' }}>{{ old($name, $placeholder->default_value) }}</textarea>
        @break

    @case('number')
        <input type="number" name="{{ $name }}" class="form-control" value="{{ old($name, $placeholder->default_value) }}" {{ $placeholder->required ? 'required' : '' }}>
        @break

    @case('date')
        <input type="date" name="{{ $name }}" class="form-control" value="{{ old($name, $placeholder->default_value) }}" {{ $placeholder->required ? 'required' : '' }}>
        @break

    @case('dropdown')
        @if ($placeholder->cascade_parent)
            <select name="{{ $name }}" class="form-select" data-cascade-datasource="{{ $placeholder->datasource }}" data-cascade-parent="{{ $placeholder->cascade_parent }}" {{ $placeholder->required ? 'required' : '' }} disabled>
                <option value="">- Pilih -</option>
            </select>
        @elseif ($options !== [])
            <select name="{{ $name }}" class="form-select" data-lookup="{{ $placeholder->datasource }}" {{ $placeholder->required ? 'required' : '' }}>
                <option value="">- Pilih -</option>
                @foreach ($options as $option)
                    <option value="{{ $option['value'] }}" {{ old($name) == $option['value'] ? 'selected' : '' }}>{{ $option['label'] }}</option>
                @endforeach
            </select>
        @else
            <input type="text" name="{{ $name }}" class="form-control" value="{{ old($name, $placeholder->default_value) }}" {{ $placeholder->required ? 'required' : '' }}>
        @endif
        @break

    @case('image')
        <input type="file" name="{{ $name }}" class="form-control" accept="image/*">
        @break

    @default
        <input type="text" name="{{ $name }}" class="form-control" value="{{ old($name, $placeholder->default_value) }}" {{ $placeholder->required ? 'required' : '' }}>
@endswitch
