@php
    $colClass = fn ($placeholder) => match ($placeholder->tipe->value) {
        'textarea' => 'col-12',
        'dropdown' => 'col-md-6',
        'date' => 'col-md-3',
        'number' => 'col-md-3',
        'image' => 'col-md-6',
        default => 'col-md-4',
    };
@endphp

<div class="card mb-3">
    <div class="card-body">
        <div class="row g-3">
            @foreach ($fields as $placeholder)
                @php
                    if ($placeholder->nama === 'nomor_surat') {
                        $placeholder->required = false;
                    }
                @endphp
                <div class="{{ $colClass($placeholder) }}">
                    <label class="form-label">
                        {{ $placeholder->label }}
                        @if ($placeholder->required)
                            <span class="text-danger">*</span>
                        @endif
                    </label>

                    @if ($placeholder->deskripsi)
                        <div class="form-text mb-1">{{ $placeholder->deskripsi }}</div>
                    @endif

                    @if ($placeholder->repeatable)
                        @include('generate._repeatable-field', ['placeholder' => $placeholder, 'dynamicFormService' => $dynamicFormService])
                    @else
                        @include('generate._field', ['placeholder' => $placeholder, 'name' => "values[{$placeholder->nama}]", 'dynamicFormService' => $dynamicFormService])
                    @endif

                    <div class="invalid-feedback d-block" data-error-for="values.{{ $placeholder->nama }}"></div>
                </div>
            @endforeach
        </div>
    </div>
</div>
