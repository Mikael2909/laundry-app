<x-app-layout>
    <x-slot name="header">
        <h1 class="topbar-title">{{ __('Dashboard') }}</h1>
    </x-slot>

    <x-low-stock-alert :items="$lowStockItems" />

    <div class="grid grid-cols-1 md:grid-cols-4 gap-3 mb-6">
        <x-status-card
            count="{{ $orderStatusCounts['baru'] ?? 0 }}"
            label="{{ __('Orderan Baru') }}"
            color="text-blue-600"
            route="{{ route('orders.index', ['status' => 'baru']) }}" />

        <x-status-card
            count="{{ $orderStatusCounts['sedang_dicuci'] ?? 0 }}"
            label="{{ __('Sedang Dicuci') }}"
            color="text-yellow-600"
            route="{{ route('orders.index', ['status' => 'sedang_dicuci']) }}" />

        <x-status-card
            count="{{ $orderStatusCounts['siap'] ?? 0 }}"
            label="{{ __('Siap Diambil/Antar') }}"
            color="text-green-600"
            route="{{ route('orders.index', ['status' => 'siap']) }}" />

        <x-status-card
            count="{{ $orderStatusCounts['selesai'] ?? 0 }}"
            label="{{ __('Selesai') }}"
            color="text-emerald-600"
            route="{{ route('orders.index', ['status' => 'selesai']) }}" />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2">
            <div class="card">
                <div class="card-body">
                    <h2 class="section-title">{{ __('Grafik Pendapatan') }}</h2>
                    <div x-data="{ tab: 'daily' }">
                        <div class="flex gap-2 mb-4">
                            <button @click="tab = 'daily'" :class="tab === 'daily' ? 'btn-primary' : 'btn-secondary'" class="btn">{{ __('Harian (30 hari)') }}</button>
                            <button @click="tab = 'monthly'" :class="tab === 'monthly' ? 'btn-primary' : 'btn-secondary'" class="btn">{{ __('Bulanan (12 bln)') }}</button>
                        </div>
                        <div x-show="tab === 'daily'">
                            <canvas id="dailyChart" height="100"></canvas>
                        </div>
                        <div x-show="tab === 'monthly'" x-cloak>
                            <canvas id="monthlyChart" height="100"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div>
            <div class="card">
                <div class="card-body">
                    <h2 class="section-title">{{ __('Pesanan Terlambat') }}</h2>
                    @forelse($overdueOrders as $order)
                        <div class="border-b border-[var(--border)] py-3 last:border-0">
                            <p class="text-sm font-medium text-[var(--text-primary)]">{{ $order->customer->nama }}</p>
                            <p class="text-caption text-[var(--text-secondary)]">{{ __('Estimasi') }}: {{ $order->estimasi_selesai->format('d M H:i') }}</p>
                            <p class="text-caption text-[var(--text-danger)]">{{ $order->estimasi_selesai->diffForHumans() }} {{ __('terlambat') }}</p>
                            <a href="{{ route('orders.show', $order) }}" class="text-[13px] text-[var(--text-accent)] hover:underline">{{ __('Lihat Order') }}</a>
                        </div>
                    @empty
                        <p class="text-sm text-[var(--text-muted)]">{{ __('Tidak ada pesanan terlambat.') }}</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            new Chart(document.getElementById('dailyChart'), {
                type: 'bar',
                data: {
                    labels: {!! json_encode($revenueDaily->pluck('date')->map(fn($d) => \Carbon\Carbon::parse($d)->format('d M'))) !!},
                    datasets: [{
                        label: '{{ __('Pendapatan Harian') }}',
                        data: {!! json_encode($revenueDaily->pluck('total')->map(fn($v) => (float) $v)) !!},
                        backgroundColor: 'rgba(79, 70, 229, 0.2)',
                        borderColor: 'rgb(79, 70, 229)',
                        borderWidth: 1
                    }]
                }
            });

            new Chart(document.getElementById('monthlyChart'), {
                type: 'bar',
                data: {
                    labels: {!! json_encode($revenueMonthly->pluck('month')) !!},
                    datasets: [{
                        label: '{{ __('Pendapatan Bulanan') }}',
                        data: {!! json_encode($revenueMonthly->pluck('total')->map(fn($v) => (float) $v)) !!},
                        backgroundColor: 'rgba(5, 150, 105, 0.2)',
                        borderColor: 'rgb(5, 150, 105)',
                        borderWidth: 1
                    }]
                }
            });
        });
    </script>
    @endpush
</x-app-layout>
