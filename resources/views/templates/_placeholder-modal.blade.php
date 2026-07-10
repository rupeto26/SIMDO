<div class="modal fade" id="modal-add-placeholder" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route("{$routePrefix}.placeholders.store", [$template, $version]) }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Placeholder</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @include('templates._placeholder-fields')
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
