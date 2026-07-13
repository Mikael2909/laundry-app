<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <h1 class="topbar-title">{{ __('Inventaris') }}</h1>
            @can('inventory.view')
                <a href="{{ route('inventory.create') }}" class="btn-primary gap-1">
                    <i class="ti ti-plus text-sm"></i> {{ __('Item Baru') }}
                </a>
            @endcan
        </div>
    </x-slot>

    <x-low-stock-alert :items="$items->filter(fn($i) => $i->is_low_stock)" />

    <div class="card">
        <div class="card-body">
            <div class="table-wrap overflow-x-auto">
                <table>
                    <thead>
                        <tr>
                            <th>{{ __('Nama Barang') }}</th>
                            <th>{{ __('Saldo Stok') }}</th>
                            <th>{{ __('Batas Minimum') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th class="text-right">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $item)
                            <tr>
                                <td class="font-medium">{{ $item->nama_barang }}</td>
                                <td>{{ $item->saldo_stok }} {{ $item->satuan }}</td>
                                <td class="text-[var(--text-secondary)]">{{ $item->batas_minimum }} {{ $item->satuan }}</td>
                                <td><x-status-badge :status="$item->stock_status" /></td>
                                <td class="text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        @can('inventory.stock-in')
                                            <button @click="$el.nextElementSibling.showModal()" class="btn-ghost !text-emerald-600 gap-1">
                                                <i class="ti ti-plus"></i> {{ __('Stok Masuk') }}
                                            </button>
                                            <dialog class="rounded-lg border border-[var(--border)] shadow-xl p-0 backdrop:bg-black/50">
                                                <form method="POST" action="{{ route('inventory.stock-in') }}" class="p-5 space-y-3 w-80">
                                                    @csrf
                                                    <input type="hidden" name="inventory_item_id" value="{{ $item->id }}">
                                                    <h3 class="text-[16px] font-medium text-[var(--text-primary)]">{{ __('Stok Masuk') }}</h3>
                                                    <p class="text-sm text-[var(--text-secondary)]">{{ $item->nama_barang }}</p>
                                                    <div>
                                                        <label class="form-label">{{ __('Jumlah') }}</label>
                                                        <input type="number" step="0.01" name="jumlah" required class="form-input" placeholder="Contoh: 10">
                                                    </div>
                                                    <div>
                                                        <label class="form-label">{{ __('Harga Beli') }}</label>
                                                        <input type="number" step="100" name="harga_beli" class="form-input" placeholder="Contoh: 50000">
                                                    </div>
                                                    <div>
                                                        <label class="form-label">{{ __('Supplier') }}</label>
                                                        <input type="text" name="supplier" class="form-input" placeholder="Nama supplier">
                                                    </div>
                                                    <div>
                                                        <label class="form-label">{{ __('Tanggal') }}</label>
                                                        <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="form-input">
                                                    </div>
                                                    <div class="flex justify-end gap-2 pt-2">
                                                        <button type="button" @click="$el.closest('dialog').close()" class="btn-secondary">{{ __('Batal') }}</button>
                                                        <button type="submit" class="btn-primary">{{ __('Simpan') }}</button>
                                                    </div>
                                                </form>
                                            </dialog>
                                        @endcan
                                        @can('inventory.stock-out')
                                            <button @click="$el.nextElementSibling.showModal()" class="btn-ghost !text-red-600 gap-1">
                                                <i class="ti ti-minus"></i> {{ __('Stok Keluar') }}
                                            </button>
                                            <dialog class="rounded-lg border border-[var(--border)] shadow-xl p-0 backdrop:bg-black/50">
                                                <form method="POST" action="{{ route('inventory.stock-out') }}" class="p-5 space-y-3 w-80">
                                                    @csrf
                                                    <input type="hidden" name="inventory_item_id" value="{{ $item->id }}">
                                                    <h3 class="text-[16px] font-medium text-[var(--text-primary)]">{{ __('Stok Keluar') }}</h3>
                                                    <p class="text-sm text-[var(--text-secondary)]">{{ $item->nama_barang }}</p>
                                                    <div>
                                                        <label class="form-label">{{ __('Jumlah') }}</label>
                                                        <input type="number" step="0.01" name="jumlah" required class="form-input" placeholder="Contoh: 5">
                                                    </div>
                                                    <div>
                                                        <label class="form-label">{{ __('Tanggal') }}</label>
                                                        <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="form-input">
                                                    </div>
                                                    <div class="flex justify-end gap-2 pt-2">
                                                        <button type="button" @click="$el.closest('dialog').close()" class="btn-secondary">{{ __('Batal') }}</button>
                                                        <button type="submit" class="btn-danger">{{ __('Simpan') }}</button>
                                                    </div>
                                                </form>
                                            </dialog>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-[var(--text-muted)] py-8">{{ __('Belum ada item stok.') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $items->links() }}</div>
        </div>
    </div>
</x-app-layout>
