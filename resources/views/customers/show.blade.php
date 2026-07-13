<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <h1 class="topbar-title">{{ $customer->nama }}</h1>
            <div class="flex gap-2">
                @can('customer.edit')
                    <a href="{{ route('customers.edit', $customer) }}" class="btn-secondary gap-1">
                        <i class="ti ti-edit"></i> {{ __('Edit') }}
                    </a>
                @endcan
                @can('customer.manage-member')
                    <form method="POST" action="{{ route('customers.toggle-member', $customer) }}">
                        @csrf
                        <button type="submit" class="btn {{ $customer->status_member === 'member' ? 'btn-secondary' : 'btn bg-purple-600 text-white hover:bg-purple-700' }}">
                            {{ $customer->status_member === 'member' ? __('Non-aktifkan Member') : __('Jadikan Member') }}
                        </button>
                    </form>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div>
            <div class="card">
                <div class="card-body">
                    <h2 class="subsection-title">{{ __('Profil') }}</h2>
                    <dl class="space-y-3 text-sm">
                        <div>
                            <dt class="text-caption text-[var(--text-secondary)]">{{ __('Nama') }}</dt>
                            <dd class="font-medium text-[var(--text-primary)]">{{ $customer->nama }}</dd>
                        </div>
                        <div>
                            <dt class="text-caption text-[var(--text-secondary)]">{{ __('No. HP') }}</dt>
                            <dd>{{ $customer->no_hp }}</dd>
                        </div>
                        <div>
                            <dt class="text-caption text-[var(--text-secondary)]">{{ __('Alamat') }}</dt>
                            <dd>{{ $customer->alamat ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-caption text-[var(--text-secondary)]">{{ __('Status') }}</dt>
                            <dd><x-status-badge :status="$customer->status_member" /></dd>
                        </div>
                        @if($customer->status_member === 'member')
                            <div>
                                <dt class="text-caption text-[var(--text-secondary)]">{{ __('Diskon') }}</dt>
                                <dd class="font-medium text-emerald-600">{{ $customer->diskon_persen }}%</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="card">
                <div class="card-body">
                    <h2 class="section-title">{{ __('Riwayat Pesanan') }}</h2>
                    <div class="table-wrap overflow-x-auto">
                        <table>
                            <thead>
                                <tr>
                                    <th>{{ __('Tanggal') }}</th>
                                    <th>{{ __('Layanan') }}</th>
                                    <th class="text-right">{{ __('Total') }}</th>
                                    <th class="text-center">{{ __('Status') }}</th>
                                    <th class="text-center">{{ __('Aksi') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($customer->orders as $order)
                                    <tr>
                                        <td class="text-[var(--text-secondary)]">{{ $order->created_at->format('d/m/Y') }}</td>
                                        <td>{{ $order->service->nama_layanan }}</td>
                                        <td class="text-right font-medium">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                        <td class="text-center"><x-status-badge :status="$order->status" /></td>
                                        <td class="text-center">
                                            <a href="{{ route('orders.show', $order) }}" class="text-[13px] text-[var(--text-accent)] hover:underline">{{ __('Detail') }}</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-[var(--text-muted)] py-8">{{ __('Belum ada transaksi.') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
