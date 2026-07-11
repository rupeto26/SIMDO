<?php

namespace App\Http\Controllers;

use App\Http\Requests\MasterWilayah\StoreKabupatenRequest;
use App\Http\Requests\MasterWilayah\StoreKecamatanRequest;
use App\Http\Requests\MasterWilayah\StoreKelurahanRequest;
use App\Http\Requests\MasterWilayah\StoreProvinsiRequest;
use App\Models\MasterKabupaten;
use App\Models\MasterKecamatan;
use App\Models\MasterProvinsi;
use App\Services\MasterWilayahService;
use App\Services\WilayahDocumentStatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MasterWilayahController extends Controller
{
    public function __construct(
        private readonly MasterWilayahService $service,
        private readonly WilayahDocumentStatService $statService,
    ) {
    }

    public function index(Request $request): View
    {
        return view('master-wilayah.index', [
            'provinsiList' => $this->service->listProvinsi($request->string('search')->toString() ?: null),
            'allProvinsi' => MasterProvinsi::orderBy('nama')->get(),
            'search' => $request->string('search')->toString(),
            'topProvinsi' => $this->statService->topProvinsiByDocumentCount(),
        ]);
    }

    public function documentCount(Request $request): JsonResponse
    {
        $level = $request->string('level')->toString();
        $nama = $request->string('nama')->toString();

        if (! $level || ! $nama) {
            return response()->json(['total' => 0]);
        }

        return response()->json(['total' => $this->statService->documentCountForWilayah($level, $nama)]);
    }

    public function storeProvinsi(StoreProvinsiRequest $request): RedirectResponse
    {
        $this->service->createProvinsi($request->validated(), $request);

        return redirect()->route('master-wilayah.index')->with('success', 'Provinsi berhasil ditambahkan.');
    }

    public function storeKabupaten(StoreKabupatenRequest $request): RedirectResponse
    {
        $this->service->createKabupaten($request->validated(), $request);

        return redirect()->route('master-wilayah.index')->with('success', 'Kabupaten/Kota berhasil ditambahkan.');
    }

    public function storeKecamatan(StoreKecamatanRequest $request): RedirectResponse
    {
        $this->service->createKecamatan($request->validated(), $request);

        return redirect()->route('master-wilayah.index')->with('success', 'Kecamatan berhasil ditambahkan.');
    }

    public function storeKelurahan(StoreKelurahanRequest $request): RedirectResponse
    {
        $this->service->createKelurahan($request->validated(), $request);

        return redirect()->route('master-wilayah.index')->with('success', 'Kelurahan/Desa berhasil ditambahkan.');
    }

    public function kabupatenByProvinsi(MasterProvinsi $provinsi): JsonResponse
    {
        return response()->json(
            $this->service->kabupatenForProvinsi($provinsi->id)->map(fn ($k) => ['id' => $k->id, 'nama' => $k->nama]),
        );
    }

    public function kecamatanByKabupaten(MasterKabupaten $kabupaten): JsonResponse
    {
        return response()->json(
            $this->service->kecamatanForKabupaten($kabupaten->id)->map(fn ($k) => ['id' => $k->id, 'nama' => $k->nama]),
        );
    }

    public function kelurahanByKecamatan(MasterKecamatan $kecamatan): JsonResponse
    {
        return response()->json(
            $this->service->kelurahanForKecamatan($kecamatan->id)->map(fn ($k) => ['id' => $k->id, 'nama' => $k->nama]),
        );
    }
}
