<div data-repeatable class="border rounded p-2">
    <div data-rows>
        <div data-row class="d-flex gap-2 align-items-start mb-2">
            <div class="flex-grow-1">
                @include('generate._field', ['placeholder' => $placeholder, 'name' => "values[{$placeholder->nama}][]", 'dynamicFormService' => $dynamicFormService])
            </div>
            <button type="button" class="btn btn-outline-danger btn-sm" data-remove-row>
                <i class="bi bi-dash-lg"></i>
            </button>
        </div>
    </div>
    <button type="button" class="btn btn-outline-primary btn-sm" data-add-row>
        <i class="bi bi-plus-lg"></i> Tambah Baris
    </button>
</div>
