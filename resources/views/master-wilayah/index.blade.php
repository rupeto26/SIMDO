@extends('layouts.app')

@section('title', 'Master Wilayah')
@section('page-title', 'Master Wilayah')

@section('content')
    <ul class="nav nav-tabs mb-3" role="tablist">
        <li class="nav-item">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-jelajah" type="button">
                <i class="bi bi-signpost-split"></i> Jelajahi Wilayah
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-provinsi" type="button">Provinsi</button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-kabupaten" type="button">Kabupaten/Kota</button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-kecamatan" type="button">Kecamatan</button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-kelurahan" type="button">Kelurahan/Desa</button>
        </li>
    </ul>

    <div class="tab-content">
        {{-- Jelajahi Wilayah: cascading dropdown browser --}}
        <div class="tab-pane fade show active" id="tab-jelajah">
            <div class="card">
                <div class="card-body">
                    <p class="text-muted">Pilih provinsi untuk melihat hierarki wilayah secara bertingkat.</p>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Provinsi</label>
                            <select id="browse-provinsi" class="form-select">
                                <option value="">- Pilih Provinsi -</option>
                                @foreach ($allProvinsi as $provinsi)
                                    <option value="{{ $provinsi->id }}">{{ $provinsi->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Kabupaten/Kota</label>
                            <select id="browse-kabupaten" class="form-select" disabled>
                                <option value="">- Pilih Provinsi Dulu -</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Kecamatan</label>
                            <select id="browse-kecamatan" class="form-select" disabled>
                                <option value="">- Pilih Kabupaten Dulu -</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Kelurahan/Desa</label>
                            <select id="browse-kelurahan" class="form-select" disabled>
                                <option value="">- Pilih Kecamatan Dulu -</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Provinsi --}}
        <div class="tab-pane fade" id="tab-provinsi">
            <div class="card mb-3">
                <div class="card-body">
                    <h6 class="card-title">Tambah Provinsi</h6>
                    <form method="POST" action="{{ route('master-wilayah.provinsi.store') }}" class="row g-2">
                        @csrf
                        <div class="col-md-3">
                            <input type="text" name="kode" class="form-control" placeholder="Kode" required>
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="nama" class="form-control" placeholder="Nama Provinsi" required>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary w-100">Tambah</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead><tr><th>Kode</th><th>Nama</th></tr></thead>
                            <tbody>
                                @forelse ($provinsiList as $item)
                                    <tr><td>{{ $item->kode }}</td><td>{{ $item->nama }}</td></tr>
                                @empty
                                    <tr><td colspan="2" class="text-center text-muted py-4">Tidak ada data.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $provinsiList->links() }}
                </div>
            </div>
        </div>

        {{-- Kabupaten --}}
        <div class="tab-pane fade" id="tab-kabupaten">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Tambah Kabupaten/Kota</h6>
                    <form method="POST" action="{{ route('master-wilayah.kabupaten.store') }}" class="row g-2">
                        @csrf
                        <div class="col-md-4">
                            <select name="provinsi_id" class="form-select" required>
                                <option value="">- Pilih Provinsi -</option>
                                @foreach ($allProvinsi as $provinsi)
                                    <option value="{{ $provinsi->id }}">{{ $provinsi->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <input type="text" name="kode" class="form-control" placeholder="Kode" required>
                        </div>
                        <div class="col-md-4">
                            <input type="text" name="nama" class="form-control" placeholder="Nama Kabupaten/Kota" required>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">Tambah</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Kecamatan --}}
        <div class="tab-pane fade" id="tab-kecamatan">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Tambah Kecamatan</h6>
                    <form method="POST" action="{{ route('master-wilayah.kecamatan.store') }}" class="row g-2">
                        @csrf
                        <div class="col-md-3">
                            <select id="kecamatan-provinsi" class="form-select">
                                <option value="">- Pilih Provinsi -</option>
                                @foreach ($allProvinsi as $provinsi)
                                    <option value="{{ $provinsi->id }}">{{ $provinsi->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="kabupaten_id" id="kecamatan-kabupaten" class="form-select" required disabled>
                                <option value="">- Pilih Provinsi Dulu -</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <input type="text" name="kode" class="form-control" placeholder="Kode" required>
                        </div>
                        <div class="col-md-3">
                            <input type="text" name="nama" class="form-control" placeholder="Nama Kecamatan" required>
                        </div>
                        <div class="col-md-1">
                            <button type="submit" class="btn btn-primary w-100">Tambah</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Kelurahan --}}
        <div class="tab-pane fade" id="tab-kelurahan">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Tambah Kelurahan/Desa</h6>
                    <form method="POST" action="{{ route('master-wilayah.kelurahan.store') }}" class="row g-2">
                        @csrf
                        <div class="col-md-2">
                            <select id="kelurahan-provinsi" class="form-select">
                                <option value="">- Provinsi -</option>
                                @foreach ($allProvinsi as $provinsi)
                                    <option value="{{ $provinsi->id }}">{{ $provinsi->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select id="kelurahan-kabupaten" class="form-select" disabled>
                                <option value="">- Kabupaten -</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="kecamatan_id" id="kelurahan-kecamatan" class="form-select" required disabled>
                                <option value="">- Kecamatan -</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <input type="text" name="kode" class="form-control" placeholder="Kode" required>
                        </div>
                        <div class="col-md-3">
                            <input type="text" name="nama" class="form-control" placeholder="Nama Kelurahan/Desa" required>
                        </div>
                        <div class="col-md-1">
                            <button type="submit" class="btn btn-primary w-100">Tambah</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
(function () {
    function populateSelect(select, items, placeholder) {
        select.innerHTML = '<option value="">' + placeholder + '</option>';
        items.forEach(function (item) {
            var option = document.createElement('option');
            option.value = item.id;
            option.textContent = item.nama;
            select.appendChild(option);
        });
        select.disabled = items.length === 0;
    }

    function cascade(parentSelect, childSelect, urlTemplate, placeholder) {
        parentSelect.addEventListener('change', function () {
            if (!parentSelect.value) {
                populateSelect(childSelect, [], placeholder);
                childSelect.dispatchEvent(new Event('change'));
                return;
            }
            fetch(urlTemplate.replace('__ID__', parentSelect.value))
                .then(function (r) { return r.json(); })
                .then(function (items) { populateSelect(childSelect, items, '- Pilih -'); });
        });
    }

    // Jelajahi Wilayah
    var bProvinsi = document.getElementById('browse-provinsi');
    var bKabupaten = document.getElementById('browse-kabupaten');
    var bKecamatan = document.getElementById('browse-kecamatan');
    var bKelurahan = document.getElementById('browse-kelurahan');
    cascade(bProvinsi, bKabupaten, '/master-wilayah/kabupaten-by-provinsi/__ID__', '- Pilih Kabupaten/Kota -');
    cascade(bKabupaten, bKecamatan, '/master-wilayah/kecamatan-by-kabupaten/__ID__', '- Pilih Kecamatan -');
    cascade(bKecamatan, bKelurahan, '/master-wilayah/kelurahan-by-kecamatan/__ID__', '- Pilih Kelurahan/Desa -');

    // Tambah Kecamatan form
    cascade(
        document.getElementById('kecamatan-provinsi'),
        document.getElementById('kecamatan-kabupaten'),
        '/master-wilayah/kabupaten-by-provinsi/__ID__',
        '- Pilih Kabupaten/Kota -'
    );

    // Tambah Kelurahan form
    var kProvinsi = document.getElementById('kelurahan-provinsi');
    var kKabupaten = document.getElementById('kelurahan-kabupaten');
    var kKecamatan = document.getElementById('kelurahan-kecamatan');
    cascade(kProvinsi, kKabupaten, '/master-wilayah/kabupaten-by-provinsi/__ID__', '- Pilih Kabupaten/Kota -');
    cascade(kKabupaten, kKecamatan, '/master-wilayah/kecamatan-by-kabupaten/__ID__', '- Pilih Kecamatan -');
})();
</script>
@endpush
