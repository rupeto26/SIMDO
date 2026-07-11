@php $groupLabel = \Illuminate\Support\Str::title(str_replace('_', ' ', $group)); @endphp

<div class="card mb-3">
    <div class="card-header">{{ $groupLabel }}</div>
    <div class="card-body">
        <div data-repeatable data-group="{{ $group }}" class="border rounded p-2">
            <div data-rows>
                <div data-row class="row g-2 align-items-end mb-2 border-bottom pb-2">
                    @foreach ($members as $member)
                        @php
                            if ($member->nama === 'nomor_surat') {
                                $member->required = false;
                            }
                        @endphp
                        <div class="col-md">
                            <label class="form-label small">
                                {{ $member->label }}
                                @if ($member->required)
                                    <span class="text-danger">*</span>
                                @endif
                            </label>
                            @include('generate._field', ['placeholder' => $member, 'name' => "values[{$group}][0][{$member->nama}]", 'dynamicFormService' => $dynamicFormService])
                        </div>
                    @endforeach
                    <div class="col-md-auto">
                        <button type="button" class="btn btn-outline-danger btn-sm" data-remove-row>
                            <i class="bi bi-dash-lg"></i>
                        </button>
                    </div>
                </div>
            </div>
            <button type="button" class="btn btn-outline-primary btn-sm" data-add-row>
                <i class="bi bi-plus-lg"></i> Tambah Baris
            </button>
        </div>
    </div>
</div>
