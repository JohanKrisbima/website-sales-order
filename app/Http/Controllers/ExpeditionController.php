<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExpeditionRequest;
use App\Models\Expedition;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ExpeditionController extends Controller
{
    public function index(): View
    {
        $expeditions = Expedition::query()
            ->orderBy('name')
            ->paginate(15);

        return view('expeditions.index', compact('expeditions'));
    }

    public function create(): View
    {
        return view('expeditions.create');
    }

    public function store(ExpeditionRequest $request): RedirectResponse
    {
        $expedition = Expedition::query()->create($request->validated());

        return redirect()
            ->route('expeditions.index')
            ->with('status', "Ekspedisi {$expedition->name} berhasil ditambahkan.");
    }

    public function edit(Expedition $expedition): View
    {
        return view('expeditions.edit', compact('expedition'));
    }

    public function update(ExpeditionRequest $request, Expedition $expedition): RedirectResponse
    {
        $expedition->update($request->validated());

        return redirect()
            ->route('expeditions.index')
            ->with('status', "Ekspedisi {$expedition->name} berhasil diperbarui.");
    }

    public function destroy(Expedition $expedition): RedirectResponse
    {
        if ($expedition->salesOrderExpeditions()->exists()) {
            return redirect()
                ->route('expeditions.index')
                ->with('error', "Ekspedisi {$expedition->name} tidak dapat dihapus karena sudah digunakan pada Surat Pesanan.");
        }

        $name = $expedition->name;
        $expedition->delete();

        return redirect()
            ->route('expeditions.index')
            ->with('status', "Ekspedisi {$name} berhasil dihapus.");
    }
}
