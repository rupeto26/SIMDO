@props(['perPage' => 15])

<div class="d-flex align-items-center gap-2">
    <label class="form-label mb-0 small text-muted" for="per-page-select">Tampilkan</label>
    <select class="form-select form-select-sm w-auto" id="per-page-select" data-per-page-select>
        @foreach ([10, 20, 30, 100] as $option)
            <option value="{{ $option }}" {{ (int) $perPage === $option ? 'selected' : '' }}>{{ $option }}</option>
        @endforeach
    </select>
    <span class="small text-muted">data</span>
</div>
