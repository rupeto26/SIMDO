@extends('layouts.app')

@section('title', 'Generate: '.$template->nama)
@section('page-title', 'Generate: '.$template->nama)

@section('content')
    <form method="POST" action="{{ route('generate.store', $template) }}" enctype="multipart/form-data" id="generate-form" data-lookup-url="{{ route('generate.lookup', ['datasource' => '__DATASOURCE__', 'id' => '__ID__']) }}" data-cascade-url="{{ route('generate.cascade', ['datasource' => '__DATASOURCE__', 'parentId' => '__PARENT__']) }}">
        @csrf

        @if (empty($items))
            <div class="card mb-3">
                <div class="card-body">
                    <p class="text-muted mb-0">Template ini belum memiliki placeholder.</p>
                </div>
            </div>
        @endif

        @php $pendingFields = []; @endphp
        @foreach ($items as $item)
            @if ($item['type'] === 'group')
                @if (!empty($pendingFields))
                    @include('generate._fields-card', ['fields' => $pendingFields, 'dynamicFormService' => $dynamicFormService])
                    @php $pendingFields = []; @endphp
                @endif
                @include('generate._repeat-group-field', ['group' => $item['group'], 'members' => $item['members'], 'dynamicFormService' => $dynamicFormService])
            @else
                @php $pendingFields[] = $item['placeholder']; @endphp
            @endif
        @endforeach
        @if (!empty($pendingFields))
            @include('generate._fields-card', ['fields' => $pendingFields, 'dynamicFormService' => $dynamicFormService])
        @endif

        <div class="mt-3">
            <button type="submit" class="btn btn-primary"><i class="bi bi-magic"></i> Generate Dokumen</button>
            <a href="{{ route('generate.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
@endsection

@push('scripts')
<script>
(function () {
    function reindexGroupRows(rowsWrapper, group) {
        rowsWrapper.querySelectorAll('[data-row]').forEach(function (row, index) {
            row.querySelectorAll('[name]').forEach(function (el) {
                el.name = el.name.replace(new RegExp('^values\\[' + group + '\\]\\[\\d+\\]'), 'values[' + group + '][' + index + ']');
            });
        });
    }

    document.querySelectorAll('[data-repeatable]').forEach(function (container) {
        var addButton = container.querySelector('[data-add-row]');
        var rowsWrapper = container.querySelector('[data-rows]');
        var group = container.getAttribute('data-group');

        addButton.addEventListener('click', function () {
            var templateRow = rowsWrapper.querySelector('[data-row]');
            var clone = templateRow.cloneNode(true);
            clone.querySelectorAll('input, select, textarea').forEach(function (el) { el.value = ''; });
            rowsWrapper.appendChild(clone);
            if (group) reindexGroupRows(rowsWrapper, group);
        });

        rowsWrapper.addEventListener('click', function (event) {
            var removeBtn = event.target.closest('[data-remove-row]');
            if (!removeBtn) return;
            var rows = rowsWrapper.querySelectorAll('[data-row]');
            if (rows.length > 1) {
                removeBtn.closest('[data-row]').remove();
                if (group) reindexGroupRows(rowsWrapper, group);
            }
        });
    });

    // Lookup: selecting a datasource-backed dropdown auto-fills sibling
    // fields in the same row/group from the same master-data record
    // (e.g. picking Nama Pegawai fills NIP and Jabatan automatically).
    var form = document.getElementById('generate-form');
    var lookupUrlTemplate = form.getAttribute('data-lookup-url');
    var cascadeUrlTemplate = form.getAttribute('data-cascade-url');

    function fieldSegment(name) {
        var match = name.match(/\[([^\[\]]+)\]$/);
        return match ? match[1] : null;
    }

    // Cascade: a dropdown with data-cascade-parent="X" stays empty/locked
    // until the field named "X" (in the same row/group scope) is chosen,
    // then it's populated via AJAX filtered by the parent's selected value.
    // Reusable for any wilayah hierarchy (Provinsi > Kabupaten > Kecamatan >
    // Kelurahan) configured through the placeholder's "Cascade dari
    // Placeholder" setting in Template Studio -- no hardcoded field names.
    function resetCascadeChildren(scope, parentSegment) {
        scope.querySelectorAll('[data-cascade-parent="' + parentSegment + '"]').forEach(function (child) {
            child.innerHTML = '<option value="">- Pilih -</option>';
            child.disabled = true;
            resetCascadeChildren(scope, fieldSegment(child.name));
        });
    }

    form.addEventListener('change', function (event) {
        var select = event.target.closest('[data-lookup]');
        if (select && select.value) {
            var datasource = select.getAttribute('data-lookup');
            var url = lookupUrlTemplate.replace('__DATASOURCE__', datasource).replace('__ID__', select.value);

            fetch(url)
                .then(function (r) { return r.json(); })
                .then(function (data) {
                    var prefix = select.name.replace(/\[[^\[\]]+\]$/, '');
                    var scope = select.closest('[data-row]') || form;

                    // Convention: a trigger field named "nama_x" auto-fills sibling
                    // fields named "{key}_x" (falling back to the exact "{key}"
                    // match used by grouped rows, e.g. nama/nip/jabatan together).
                    var triggerSegment = fieldSegment(select.name) || '';
                    var suffix = triggerSegment.replace(/^nama/, '');

                    Object.keys(data).forEach(function (key) {
                        var target = scope.querySelector('[name="' + prefix + '[' + key + ']"]')
                            || (suffix ? scope.querySelector('[name="' + prefix + '[' + key + suffix + ']"]') : null);

                        if (target && target !== select) {
                            target.value = data[key];
                        }
                    });
                });
        }

        var changedSegment = fieldSegment(event.target.name);
        if (!changedSegment) return;

        var scope = event.target.closest('[data-row]') || form;
        var children = scope.querySelectorAll('[data-cascade-parent="' + changedSegment + '"]');
        if (children.length === 0) return;

        children.forEach(function (child) {
            var childDatasource = child.getAttribute('data-cascade-datasource');
            child.innerHTML = '<option value="">- Pilih -</option>';
            child.disabled = true;
            resetCascadeChildren(scope, fieldSegment(child.name));

            if (!event.target.value) return;

            var url = cascadeUrlTemplate.replace('__DATASOURCE__', childDatasource).replace('__PARENT__', event.target.value);

            fetch(url)
                .then(function (r) { return r.json(); })
                .then(function (options) {
                    options.forEach(function (option) {
                        var opt = document.createElement('option');
                        opt.value = option.value;
                        opt.textContent = option.label;
                        child.appendChild(opt);
                    });
                    child.disabled = false;

                    // A parent with exactly one matching child (e.g. each
                    // Provinsi has exactly one Kanwil) doesn't need the
                    // operator to pick from a 1-option dropdown -- select it
                    // automatically and cascade downstream (e.g. Kantah)
                    // exactly as if the operator had chosen it themselves.
                    if (options.length === 1) {
                        child.value = options[0].value;
                        child.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                });
        });
    });
})();
</script>
@endpush
