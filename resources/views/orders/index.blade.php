<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <h1 class="topbar-title">{{ __('Pesanan') }}</h1>
            @can('order.create')
                <a href="{{ route('orders.create') }}" class="btn-primary gap-1">
                    <i class="ti ti-plus text-sm"></i> {{ __('Pesanan Baru') }}
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="card">
        <div class="card-body">
            <form method="GET" class="filter-bar">
                <div class="relative flex-1 max-w-xs">
                    <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-sm text-[var(--text-muted)]"></i>
                    <input type="text" name="search" placeholder="{{ __('Cari pelanggan...') }}" value="{{ request('search') }}" class="form-input !pl-8">
                </div>
                <select name="status" class="form-input w-auto">
                    <option value="">{{ __('Semua Status') }}</option>
                    <option value="baru" @selected(request('status') === 'baru')>{{ __('Baru') }}</option>
                    <option value="sedang_dicuci" @selected(request('status') === 'sedang_dicuci')>{{ __('Sedang Dicuci') }}</option>
                    <option value="siap" @selected(request('status') === 'siap')>{{ __('Siap Diambil') }}</option>
                    <option value="selesai" @selected(request('status') === 'selesai')>{{ __('Selesai') }}</option>
                </select>
                <button type="submit" class="btn-secondary">{{ __('Filter') }}</button>
            </form>

            <div class="table-wrap overflow-x-auto">
                <table>
                    <thead>
                        <tr>
                            <th>{{ __('ID') }}</th>
                            <th>{{ __('Pelanggan') }}</th>
                            <th>{{ __('Layanan') }}</th>
                            <th>{{ __('Total') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th>{{ __('Pembayaran') }}</th>
                            <th>{{ __('Estimasi') }}</th>
                            <th class="text-right">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                            <tr>
                                <td class="text-[var(--text-muted)]">#{{ $order->id }}</td>
                                <td class="font-medium">{{ $order->customer->nama }}</td>
                                <td>{{ $order->service->nama_layanan }}</td>
                                <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                <td><x-status-badge :status="$order->status" /></td>
                                <td><x-status-badge :status="$order->status_pembayaran" /></td>
                                <td class="text-[var(--text-secondary)]">{{ $order->estimasi_selesai->format('d M H:i') }}</td>
                                <td class="text-right">
                                    <a href="{{ route('orders.show', $order) }}" class="text-[13px] text-[var(--text-accent)] hover:underline font-medium">{{ __('Detail') }}</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-[var(--text-muted)] py-8">{{ __('Belum ada pesanan.') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                {{ $orders->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
