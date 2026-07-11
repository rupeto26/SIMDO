<?php

namespace App\Http\Controllers;

use App\Http\Requests\MasterPegawai\StorePegawaiRequest;
use App\Http\Requests\MasterPegawai\UpdatePegawaiRequest;
use App\Models\MasterPegawai;
use App\Services\MasterPegawaiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MasterPegawaiController extends Controller
{
    public function __construct(private readonly MasterPegawaiService $service)
    {
    }

    public function index(Request $request): View
    {
        $withTrashed = $request->boolean('trashed');

        return view('master-pegawai.index', [
            'pegawai' => $this->service->list($request->string('search')->toString() ?: null, $withTrashed, $request->perPage()),
            'search' => $request->string('search')->toString(),
            'trashed' => $withTrashed,
            'perPage' => $request->perPage(),
        ]);
    }

    public function create(): View
    {
        return view('master-pegawai.create');
    }

    public function store(StorePegawaiRequest $request): RedirectResponse
    {
        $this->service->create($request->validated(), $request);

        return redirect()->route('master-pegawai.index')->with('success', 'Pegawai berhasil ditambahkan.');
    }

    public function edit(MasterPegawai $master_pegawai): View
    {
        return view('master-pegawai.edit', ['pegawai' => $master_pegawai]);
    }

    public function update(UpdatePegawaiRequest $request, MasterPegawai $master_pegawai): RedirectResponse
    {
        $this->service->update($master_pegawai, $request->validated(), $request);

        return redirect()->route('master-pegawai.index')->with('success', 'Pegawai berhasil diperbarui.');
    }

    public function destroy(Request $request, MasterPegawai $master_pegawai): RedirectResponse
    {
        $this->service->delete($master_pegawai, $request);

        return redirect()->route('master-pegawai.index')->with('success', 'Pegawai berhasil dihapus.');
    }

    public function restore(Request $request, string $master_pegawai): RedirectResponse
    {
        $this->service->restore($master_pegawai, $request);

        return redirect()->route('master-pegawai.index')->with('success', 'Pegawai berhasil dipulihkan.');
    }
}
