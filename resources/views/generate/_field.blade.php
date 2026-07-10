@php
    // Cascade dropdowns start empty/disabled and are populated via AJAX once
    // their parent is chosen (see generate/create.blade.php) -- fetching
    // their full option list here would be wasted work, and for a
    // large datasource like Kelurahan/Desa (~84k rows), expensive.
    $options = $placeholder->tipe->value === 'dropdown' && ! $placeholder->cascade_parent
        ? $dynamicFormService->datasourceOptions($placeholder->datasource)
        : [];
@endphp

@php
    // readonly (not disabled) so the value still submits with the form --
    // meant for fields auto-filled by another field's lookup (see the
    // "data-lookup" JS in generate/create.blade.php) where manual typing
    // would let the operator drift the value away from the source of truth.
    $readonlyAttr = $placeholder->readonly ? 'readonly' : '';
@endphp

@switch($placeholder->tipe->value)
    @case('textarea')
        <textarea name="{{ $name }}" class="form-control" rows="3" {{ $placeholder->required ? 'required' : '' }} {{ $readonlyAttr }}>{{ old($name, $placeholder->default_value) }}</textarea>
        @break

    @case('number')
        <input type="number" name="{{ $name }}" class="form-control" value="{{ old($name, $placeholder->default_value) }}" {{ $placeholder->required ? 'required' : '' }} {{ $readonlyAttr }}>
        @break

    @case('date')
        <input type="date" name="{{ $name }}" class="form-control" value="{{ old($name, $placeholder->default_value) }}" {{ $placeholder->required ? 'required' : '' }} {{ $readonlyAttr }}>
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
        <input type="text" name="{{ $name }}" class="form-control" value="{{ old($name, $placeholder->default_value) }}" {{ $placeholder->required ? 'required' : '' }} {{ $readonlyAttr }}>
@endswitch
