<x-app-layout title="Master Data Customer">
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Master Data Customer</h1>
                <p class="text-sm text-slate-600 mt-1">
                    Kelola daftar pelanggan yang tersedia untuk pembuatan Surat Pesanan.
                </p>
            </div>
            <a href="{{ route('customers.create') }}" class="btn-primary shrink-0">
                + Tambah Customer
            </a>
        </div>

        <section class="glass-card p-6">
            <div class="so-table-wrap">
                <table class="so-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Customer</th>
                            <th>Alamat</th>
                            <th>Telepon</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($customers as $customer)
                            <tr>
                                <td class="font-semibold text-slate-900 whitespace-nowrap tabular-nums">
                                    {{ $customer->code }}
                                </td>
                                <td class="font-medium text-slate-800">
                                    {{ $customer->name }}
                                </td>
                                <td class="text-slate-600">
                                    {{ $customer->address ?: '-' }}
                                </td>
                                <td class="text-slate-700 tabular-nums whitespace-nowrap">
                                    {{ $customer->phone ?: '-' }}
                                </td>
                                <td class="text-center whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('customers.edit', $customer) }}" class="btn-secondary">
                                            Edit
                                        </a>
                                        <form
                                            method="POST"
                                            action="{{ route('customers.destroy', $customer) }}"
                                            class="confirm-delete-form"
                                            data-confirm="Hapus customer {{ $customer->name }}?"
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
                                    Belum ada data customer.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($customers->hasPages())
                <div class="mt-6">
                    {{ $customers->links() }}
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
