@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    <p class="text-muted">Selamat datang, {{ auth()->user()->name }}.</p>

    <div class="row g-3">
        @if (auth()->user()->isAdministrator())
            @foreach ([
                ['label' => 'Total Template', 'value' => $stats['total_template'], 'icon' => 'file-earmark-text', 'color' => 'primary'],
                ['label' => 'Template Published', 'value' => $stats['template_published'], 'icon' => 'send-check', 'color' => 'success'],
                ['label' => 'Template Draft', 'value' => $stats['template_draft'], 'icon' => 'pencil-square', 'color' => 'warning'],
                ['label' => 'Template Archived', 'value' => $stats['template_archived'], 'icon' => 'archive', 'color' => 'secondary'],
                ['label' => 'Total Pegawai', 'value' => $stats['total_pegawai'], 'icon' => 'people', 'color' => 'info'],
                ['label' => 'Generate Hari Ini', 'value' => $stats['generate_hari_ini'], 'icon' => 'magic', 'color' => 'primary'],
                ['label' => 'Generate Bulan Ini', 'value' => $stats['generate_bulan_ini'], 'icon' => 'calendar-month', 'color' => 'primary'],
                ['label' => 'Total Dokumen', 'value' => $stats['total_dokumen'], 'icon' => 'files', 'color' => 'dark'],
            ] as $card)
                <div class="col-md-3 col-sm-6">
                    <div class="card h-100">
                        <div class="card-body d-flex align-items-center gap-3">
                            <div class="fs-2 text-{{ $card['color'] }}"><i class="bi bi-{{ $card['icon'] }}"></i></div>
                            <div>
                                <div class="fs-4 fw-bold">{{ $card['value'] }}</div>
                                <div class="text-muted small">{{ $card['label'] }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            @foreach ([
                ['label' => 'Generate Hari Ini', 'value' => $stats['generate_hari_ini'], 'icon' => 'magic', 'color' => 'primary'],
                ['label' => 'Riwayat Saya', 'value' => $stats['riwayat_saya'], 'icon' => 'clock-history', 'color' => 'info'],
            ] as $card)
                <div class="col-md-3 col-sm-6">
                    <div class="card h-100">
                        <div class="card-body d-flex align-items-center gap-3">
                            <div class="fs-2 text-{{ $card['color'] }}"><i class="bi bi-{{ $card['icon'] }}"></i></div>
                            <div>
                                <div class="fs-4 fw-bold">{{ $card['value'] }}</div>
                                <div class="text-muted small">{{ $card['label'] }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>

    @if (auth()->user()->isAdministrator() && $topProvinsi->isNotEmpty())
        <div class="row g-3 mt-1">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <i class="bi bi-geo-alt"></i> Provinsi Terbanyak Berkas
                    </div>
                    <div class="card-body">
                        <ol class="mb-0 ps-3">
                            @foreach ($topProvinsi as $item)
                                <li class="mb-1">
                                    {{ $item->nama }}
                                    <span class="badge text-bg-primary ms-1">{{ $item->total }} dokumen</span>
                                </li>
                            @endforeach
                        </ol>
                        <a href="{{ route('master-wilayah.index') }}" class="small">Lihat rincian di peta wilayah &raquo;</a>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="row g-3 mt-1">
        <div class="col-12">
            <div class="card">
                <div class="card-header">Akses Cepat</div>
                <div class="card-body d-flex flex-wrap gap-2">
                    <a href="{{ route('generate.index') }}" class="btn btn-outline-primary"><i class="bi bi-magic"></i> Generate Dokumen</a>
                    @if (auth()->user()->isAdministrator())
                        <a href="{{ route('templates.create') }}" class="btn btn-outline-primary"><i class="bi bi-upload"></i> Upload Template</a>
                        <a href="{{ route('master-pegawai.index') }}" class="btn btn-outline-primary"><i class="bi bi-people"></i> Kelola Pegawai</a>
                        <a href="{{ route('master-kanwil.index') }}" class="btn btn-outline-primary"><i class="bi bi-building"></i> Kelola Kanwil</a>
                        <a href="{{ route('master-kantah.index') }}" class="btn btn-outline-primary"><i class="bi bi-building"></i> Kelola Kantah</a>
                    @endif
                    <a href="{{ route('history.index') }}" class="btn btn-outline-primary"><i class="bi bi-clock-history"></i> Lihat Riwayat</a>
                    <a href="{{ route('document-tools.index') }}" class="btn btn-outline-primary"><i class="bi bi-file-earmark-arrow-up"></i> Konversi Dokumen</a>
                </div>
            </div>
        </div>
    </div>
@endsection
