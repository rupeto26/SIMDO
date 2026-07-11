@extends('layouts.app')

@section('title', 'Master Wilayah')
@section('page-title', 'Master Wilayah')

@push('styles')
    {{-- Leaflet only loaded on this page -- not pulled into the rest of the
         app's page weight. Tiles come straight from OpenStreetMap to the
         browser, so nothing is stored or processed on our server. --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
@endpush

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

                    <div class="position-relative mt-3">
                        <div id="wilayah-map" style="height: 420px; border-radius: .375rem;"></div>
                        <div id="wilayah-map-status" class="position-absolute top-0 start-0 m-2 badge text-bg-light border d-none"></div>
                    </div>

                    <div id="wilayah-document-count" class="alert alert-primary mt-3 d-none mb-0">
                        <i class="bi bi-file-earmark-text"></i>
                        <span data-wilayah-document-count-text></span>
                    </div>
                </div>
            </div>

            @if ($topProvinsi->isNotEmpty())
                <div class="card mt-3">
                    <div class="card-header">Provinsi Terbanyak Berkas</div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Provinsi</th>
                                        <th class="text-end">Jumlah Berkas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($topProvinsi as $item)
                                        <tr>
                                            <td>{{ $item->nama }}</td>
                                            <td class="text-end">{{ $item->total }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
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
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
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

    // Peta Jelajahi Wilayah -- Leaflet + OpenStreetMap tiles (langsung dari
    // browser ke OSM, tidak lewat server kita) dan koordinat dicari on-demand
    // lewat Nominatim (OSM) hanya saat dropdown berubah -- tidak ada
    // koordinat yang disimpan di database, tidak ada proses tambahan di
    // backend.
    (function initWilayahMap() {
        var mapEl = document.getElementById('wilayah-map');
        if (!mapEl || typeof L === 'undefined') return;

        var statusEl = document.getElementById('wilayah-map-status');
        var map = L.map(mapEl, { scrollWheelZoom: false }).setView([-2.5, 118], 5);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            maxZoom: 18,
        }).addTo(map);

        var marker = null;
        var requestSeq = 0;
        var lastQuery = null;

        function setStatus(text) {
            if (!text) {
                statusEl.classList.add('d-none');
                return;
            }
            statusEl.textContent = text;
            statusEl.classList.remove('d-none');
        }

        function selectedLabel(select) {
            return select.value && select.selectedOptions[0] ? select.selectedOptions[0].textContent : null;
        }

        function updateLocation() {
            var parts = [selectedLabel(bKelurahan), selectedLabel(bKecamatan), selectedLabel(bKabupaten), selectedLabel(bProvinsi)]
                .filter(Boolean);

            if (parts.length === 0) {
                setStatus(null);
                return;
            }

            var query = parts.join(', ') + ', Indonesia';
            if (query === lastQuery) return;
            lastQuery = query;

            var zoomByDepth = [7, 9, 11, 13];
            var zoom = zoomByDepth[parts.length - 1] || 13;
            var thisRequest = ++requestSeq;

            setStatus('Mencari lokasi...');

            fetch('https://nominatim.openstreetmap.org/search?format=json&limit=1&countrycodes=id&q=' + encodeURIComponent(query))
                .then(function (r) { return r.json(); })
                .then(function (results) {
                    if (thisRequest !== requestSeq) return; // dropdown lain sudah dipilih, hasil ini sudah usang
                    if (!results.length) {
                        setStatus('Lokasi tidak ditemukan di peta.');
                        return;
                    }
                    setStatus(null);
                    var lat = parseFloat(results[0].lat);
                    var lon = parseFloat(results[0].lon);
                    map.setView([lat, lon], zoom);
                    if (marker) map.removeLayer(marker);
                    marker = L.marker([lat, lon]).addTo(map).bindPopup(parts[0]).openPopup();
                })
                .catch(function () {
                    if (thisRequest !== requestSeq) return;
                    setStatus('Gagal memuat lokasi (periksa koneksi internet).');
                });
        }

        [bProvinsi, bKabupaten, bKecamatan, bKelurahan].forEach(function (select) {
            // setTimeout kecil supaya cascade() di atas sempat mereset
            // dropdown turunan dulu sebelum kita baca nilai terpilihnya.
            select.addEventListener('change', function () {
                setTimeout(updateLocation, 250);
                setTimeout(updateDocumentCount, 250);
            });
        });
    })();

    // Jumlah berkas untuk wilayah yang sedang dipilih -- level TERDALAM yang
    // sudah dipilih menentukan level pencarian (kalau Kelurahan dipilih,
    // hitung berdasarkan Kelurahan; kalau baru Provinsi, hitung berdasarkan
    // Provinsi), dicocokkan lewat WilayahDocumentStatService di backend.
    function updateDocumentCount() {
        var countEl = document.getElementById('wilayah-document-count');
        var textEl = countEl.querySelector('[data-wilayah-document-count-text]');
        if (!countEl || !textEl) return;

        var levels = [
            { select: bKelurahan, level: 'kelurahan' },
            { select: bKecamatan, level: 'kecamatan' },
            { select: bKabupaten, level: 'kabupaten' },
            { select: bProvinsi, level: 'provinsi' },
        ];
        var selected = levels.find(function (l) { return l.select.value; });

        if (!selected) {
            countEl.classList.add('d-none');
            return;
        }

        var nama = selected.select.selectedOptions[0].textContent;
        var url = '/master-wilayah/document-count?level=' + selected.level + '&nama=' + encodeURIComponent(nama);

        fetch(url)
            .then(function (r) { return r.json(); })
            .then(function (data) {
                textEl.textContent = data.total + ' dokumen dihasilkan untuk ' + nama;
                countEl.classList.remove('d-none');
            })
            .catch(function () {
                countEl.classList.add('d-none');
            });
    }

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
