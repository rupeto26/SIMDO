<?php

namespace App\Http\Controllers;

use App\Http\Requests\MasterKanwil\StoreKanwilRequest;
use App\Http\Requests\MasterKanwil\UpdateKanwilRequest;
use App\Models\MasterKanwil;
use App\Models\MasterProvinsi;
use App\Services\MasterKanwilService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MasterKanwilController extends Controller
{
    public function __construct(private readonly MasterKanwilService $service)
    {
    }

    public function index(Request $request): View
    {
        $withTrashed = $request->boolean('trashed');

        return view('master-kanwil.index', [
            'kanwil' => $this->service->list($request->string('search')->toString() ?: null, $withTrashed, $request->perPage()),
            'search' => $request->string('search')->toString(),
            'trashed' => $withTrashed,
            'perPage' => $request->perPage(),
        ]);
    }

    public function create(): View
    {
        return view('master-kanwil.create', ['provinsiList' => MasterProvinsi::orderBy('nama')->get()]);
    }

    public function store(StoreKanwilRequest $request): RedirectResponse
    {
        $this->service->create($request->validated(), $request);

        return redirect()->route('master-kanwil.index')->with('success', 'Kanwil berhasil ditambahkan.');
    }

    public function edit(MasterKanwil $master_kanwil): View
    {
        return view('master-kanwil.edit', [
            'kanwil' => $master_kanwil,
            'provinsiList' => MasterProvinsi::orderBy('nama')->get(),
        ]);
    }

    public function update(UpdateKanwilRequest $request, MasterKanwil $master_kanwil): RedirectResponse
    {
        $this->service->update($master_kanwil, $request->validated(), $request);

        return redirect()->route('master-kanwil.index')->with('success', 'Kanwil berhasil diperbarui.');
    }

    public function destroy(Request $request, MasterKanwil $master_kanwil): RedirectResponse
    {
        $this->service->delete($master_kanwil, $request);

        return redirect()->route('master-kanwil.index')->with('success', 'Kanwil berhasil dihapus.');
    }

    public function restore(Request $request, int $master_kanwil): RedirectResponse
    {
        $this->service->restore($master_kanwil, $request);

        return redirect()->route('master-kanwil.index')->with('success', 'Kanwil berhasil dipulihkan.');
    }
}
