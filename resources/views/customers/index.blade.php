<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <h1 class="topbar-title">{{ __('Pelanggan') }}</h1>
            @can('customer.create')
                <a href="{{ route('customers.create') }}" class="btn-primary gap-1">
                    <i class="ti ti-plus text-sm"></i> {{ __('Pelanggan Baru') }}
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="card">
        <div class="card-body">
            <form method="GET" class="filter-bar">
                <div class="relative flex-1 max-w-xs">
                    <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-sm text-[var(--text-muted)]"></i>
                    <input type="text" name="search" placeholder="{{ __('Cari nama atau nomor HP...') }}" value="{{ request('search') }}" class="form-input !pl-8">
                </div>
                <button type="submit" class="btn-secondary">{{ __('Cari') }}</button>
            </form>

            <div class="table-wrap overflow-x-auto">
                <table>
                    <thead>
                        <tr>
                            <th>{{ __('Nama') }}</th>
                            <th>{{ __('No. HP') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th>{{ __('Total Transaksi') }}</th>
                            <th class="text-right">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customers as $customer)
                            <tr>
                                <td class="font-medium">{{ $customer->nama }}</td>
                                <td>{{ $customer->no_hp }}</td>
                                <td><x-status-badge :status="$customer->status_member" /></td>
                                <td>{{ $customer->orders_count }}x</td>
                                <td class="text-right">
                                    <a href="{{ route('customers.show', $customer) }}" class="text-[13px] text-[var(--text-accent)] hover:underline font-medium">{{ __('Detail') }}</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-[var(--text-muted)] py-8">{{ __('Belum ada pelanggan.') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $customers->links() }}</div>
        </div>
    </div>
</x-app-layout>
