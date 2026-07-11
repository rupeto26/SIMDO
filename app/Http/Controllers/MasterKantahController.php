<?php

namespace App\Http\Controllers;

use App\Http\Requests\MasterKantah\StoreKantahRequest;
use App\Http\Requests\MasterKantah\UpdateKantahRequest;
use App\Models\MasterKantah;
use App\Models\MasterKanwil;
use App\Services\MasterKantahService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MasterKantahController extends Controller
{
    public function __construct(private readonly MasterKantahService $service)
    {
    }

    public function index(Request $request): View
    {
        $withTrashed = $request->boolean('trashed');

        return view('master-kantah.index', [
            'kantah' => $this->service->list($request->string('search')->toString() ?: null, $withTrashed, $request->perPage()),
            'search' => $request->string('search')->toString(),
            'trashed' => $withTrashed,
            'perPage' => $request->perPage(),
        ]);
    }

    public function create(): View
    {
        return view('master-kantah.create', ['kanwilList' => MasterKanwil::orderBy('nama')->get()]);
    }

    public function store(StoreKantahRequest $request): RedirectResponse
    {
        $this->service->create($request->validated(), $request);

        return redirect()->route('master-kantah.index')->with('success', 'Kantah berhasil ditambahkan.');
    }

    public function edit(MasterKantah $master_kantah): View
    {
        return view('master-kantah.edit', [
            'kantah' => $master_kantah,
            'kanwilList' => MasterKanwil::orderBy('nama')->get(),
        ]);
    }

    public function update(UpdateKantahRequest $request, MasterKantah $master_kantah): RedirectResponse
    {
        $this->service->update($master_kantah, $request->validated(), $request);

        return redirect()->route('master-kantah.index')->with('success', 'Kantah berhasil diperbarui.');
    }

    public function destroy(Request $request, MasterKantah $master_kantah): RedirectResponse
    {
        $this->service->delete($master_kantah, $request);

        return redirect()->route('master-kantah.index')->with('success', 'Kantah berhasil dihapus.');
    }

    public function restore(Request $request, int $master_kantah): RedirectResponse
    {
        $this->service->restore($master_kantah, $request);

        return redirect()->route('master-kantah.index')->with('success', 'Kantah berhasil dipulihkan.');
    }
}
