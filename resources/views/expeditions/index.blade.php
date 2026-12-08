<x-app-layout title="Master Data Ekspedisi">
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Master Data Ekspedisi</h1>
                <p class="text-sm text-slate-600 mt-1">
                    Daftar mitra ekspedisi beserta tarif per kilogram (kg) dan per kubikasi (m3).
                </p>
            </div>
            <a href="{{ route('expeditions.create') }}" class="btn-primary shrink-0">
                + Tambah Ekspedisi
            </a>
        </div>

        <section class="glass-card p-6">
            <div class="so-table-wrap">
                <table class="so-table">
                    <thead>
                        <tr>
                            <th>Nama Ekspedisi</th>
                            <th class="text-right">Tarif per Kg</th>
                            <th class="text-right">Tarif per m3</th>
                            <th class="text-center">Skema Tarif</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($expeditions as $expedition)
                            @php
                                $hasKg = $expedition->rate_per_kg !== null;
                                $hasM3 = $expedition->rate_per_m3 !== null;
                                $scheme = $hasKg && $hasM3 ? 'KG & M3 (Max)' : ($hasKg ? 'KG Only' : 'M3 Only');
                            @endphp
                            <tr>
                                <td class="font-semibold text-slate-900">
                                    {{ $expedition->name }}
                                </td>
                                <td class="text-right tabular-nums text-slate-700 whitespace-nowrap">
                                    {{ $hasKg ? 'Rp '.number_format($expedition->rate_per_kg, 2, ',', '.') : '-' }}
                                </td>
                                <td class="text-right tabular-nums text-slate-700 whitespace-nowrap">
                                    {{ $hasM3 ? 'Rp '.number_format($expedition->rate_per_m3, 2, ',', '.') : '-' }}
                                </td>
                                <td class="text-center whitespace-nowrap">
                                    <span class="basis-badge">{{ $scheme }}</span>
                                </td>
                                <td class="text-center whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('expeditions.edit', $expedition) }}" class="btn-secondary">
                                            Edit
                                        </a>
                                        <form
                                            method="POST"
                                            action="{{ route('expeditions.destroy', $expedition) }}"
                                            class="confirm-delete-form"
                                            data-confirm="Hapus ekspedisi {{ $expedition->name }}?"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-danger-ghost">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-slate-500 py-10">
                                    Belum ada data ekspedisi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($expeditions->hasPages())
                <div class="mt-6">
                    {{ $expeditions->links() }}
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
