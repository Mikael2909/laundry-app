<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <h1 class="topbar-title">{{ __('Detail Pesanan') }} #{{ $order->id }}</h1>
            <div class="flex gap-2">
                @can('order.print-receipt')
                    <a href="{{ route('orders.print', $order) }}" target="_blank" class="btn-secondary gap-1">
                        <i class="ti ti-printer"></i> {{ __('Cetak 80mm') }}
                    </a>
                    <a href="{{ route('orders.print-58', $order) }}" target="_blank" class="btn-secondary gap-1">
                        <i class="ti ti-printer"></i> {{ __('Cetak 58mm') }}
                    </a>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2 space-y-4">
            <div class="card">
                <div class="card-body">
                    <h2 class="section-title">{{ __('Informasi Pelanggan') }}</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <span class="text-caption text-[var(--text-secondary)]">{{ __('Nama') }}</span>
                            <p class="font-medium text-[var(--text-primary)]">{{ $order->customer->nama }}</p>
                        </div>
                        <div>
                            <span class="text-caption text-[var(--text-secondary)]">{{ __('No. HP') }}</span>
                            <p class="font-medium text-[var(--text-primary)]">{{ $order->customer->no_hp }}</p>
                        </div>
                        <div>
                            <span class="text-caption text-[var(--text-secondary)]">{{ __('Status') }}</span>
                            <p><x-status-badge :status="$order->customer->status_member" /></p>
                        </div>
                        <div>
                            <span class="text-caption text-[var(--text-secondary)]">{{ __('Alamat') }}</span>
                            <p class="text-sm text-[var(--text-primary)]">{{ $order->customer->alamat ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h2 class="section-title">{{ __('Status Pesanan') }}</h2>
                    <x-order-status-stepper :currentStatus="$order->status" :orderId="$order->id" />
                    @can('order.update-status')
                        <div class="mt-4 flex items-center gap-2">
                            <form method="POST" action="{{ route('orders.update-status', $order) }}" class="flex items-center gap-2">
                                @csrf @method('PUT')
                                <select name="status" class="form-input w-auto">
                                    <option value="baru" @selected($order->status === 'baru')>{{ __('Baru') }}</option>
                                    <option value="sedang_dicuci" @selected($order->status === 'sedang_dicuci')>{{ __('Sedang Dicuci') }}</option>
                                    <option value="siap" @selected($order->status === 'siap')>{{ __('Siap Diambil') }}</option>
                                    <option value="selesai" @selected($order->status === 'selesai')>{{ __('Selesai') }}</option>
                                </select>
                                <button type="submit" class="btn-primary">{{ __('Update Status') }}</button>
                            </form>
                        </div>
                    @endcan
                </div>
            </div>

            @if($order->jenis_layanan === 'kiloan')
                <div class="card">
                    <div class="card-body">
                        <h2 class="section-title">{{ __('Berat & Tagihan') }}</h2>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <span class="text-caption text-[var(--text-secondary)]">{{ __('Berat Input') }}</span>
                                <p class="font-medium text-[var(--text-primary)]">{{ $order->berat_input }} kg</p>
                            </div>
                            <div>
                                <span class="text-caption text-[var(--text-secondary)]">{{ __('Berat Aktual') }}</span>
                                <p class="font-medium text-[var(--text-primary)]">{{ $order->berat_aktual ?? '-' }} kg</p>
                                @can('order.update-weight')
                                    <form method="POST" action="{{ route('orders.update-weight', $order) }}" class="mt-2 flex items-center gap-2">
                                        @csrf @method('PUT')
                                        <input type="number" step="0.1" name="berat_aktual" value="{{ $order->berat_aktual ?? $order->berat_input }}" class="form-input w-24">
                                        <button type="submit" class="btn-ghost">{{ __('Update') }}</button>
                                    </form>
                                @endcan
                            </div>
                        </div>
                        <div class="mt-4 space-y-1 text-sm border-t border-[var(--border)] pt-4">
                            <div class="flex justify-between">
                                <span class="text-[var(--text-secondary)]">{{ __('Subtotal') }}</span>
                                <span class="font-medium">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                            </div>
                            @if($order->diskon > 0)
                                <div class="flex justify-between text-emerald-600">
                                    <span>{{ __('Diskon') }}</span>
                                    <span>-Rp {{ number_format($order->diskon, 0, ',', '.') }}</span>
                                </div>
                            @endif
                            <hr class="border-[var(--border)]">
                            <div class="flex justify-between font-bold text-lg">
                                <span>{{ __('Total') }}</span>
                                <span class="text-[var(--text-accent)]">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <h2 class="section-title">{{ __('Histori Aktivitas') }}</h2>
                    <x-audit-trail-timeline :activities="$activities" />
                </div>
            </div>
        </div>

        <div class="space-y-4">
            <div class="card">
                <div class="card-body">
                    <h2 class="subsection-title">{{ __('Info Pesanan') }}</h2>
                    <dl class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-[var(--text-secondary)]">{{ __('Layanan') }}</dt>
                            <dd class="font-medium">{{ $order->service->nama_layanan }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-[var(--text-secondary)]">{{ __('Jenis') }}</dt>
                            <dd>{{ $order->jenis_layanan === 'kiloan' ? __('Kiloan') : __('Satuan') }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-[var(--text-secondary)]">{{ __('Status') }}</dt>
                            <dd><x-status-badge :status="$order->status" /></dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-[var(--text-secondary)]">{{ __('Pembayaran') }}</dt>
                            <dd><x-status-badge :status="$order->status_pembayaran" /></dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-[var(--text-secondary)]">{{ __('Estimasi') }}</dt>
                            <dd>{{ $order->estimasi_selesai->format('d M Y H:i') }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-[var(--text-secondary)]">{{ __('Kasir') }}</dt>
                            <dd>{{ $order->createdBy->name }}</dd>
                        </div>
                        @if($order->catatan)
                            <div>
                                <dt class="text-[var(--text-secondary)]">{{ __('Catatan') }}</dt>
                                <dd class="mt-1 text-[var(--text-primary)]">{{ $order->catatan }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h2 class="subsection-title">{{ __('Riwayat Pelanggan') }}</h2>
                    @foreach($order->customer->orders()->with('service')->latest()->limit(5)->get() as $prevOrder)
                        <div class="flex items-center justify-between py-2 border-b border-[var(--border)] last:border-0 text-sm">
                            <span class="text-[var(--text-secondary)]">{{ $prevOrder->created_at->format('d M') }}</span>
                            <span>{{ $prevOrder->service->nama_layanan }}</span>
                            <span class="font-medium">Rp {{ number_format($prevOrder->total, 0, ',', '.') }}</span>
                            <x-status-badge :status="$prevOrder->status" />
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
