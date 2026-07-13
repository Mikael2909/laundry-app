<x-app-layout>
    <x-slot name="header">
        <h1 class="topbar-title">{{ __('Tambah Item Stok') }}</h1>
    </x-slot>

    <div class="max-w-xl">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('inventory.store') }}">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="form-label">{{ __('Nama Barang') }}</label>
                            <input type="text" name="nama_barang" value="{{ old('nama_barang') }}" required class="form-input" placeholder="{{ __('Contoh: Deterjen Cair') }}">
                        </div>
                        <div>
                            <label class="form-label">{{ __('Satuan') }}</label>
                            <select name="satuan" required class="form-input">
                                <option value="kg">kg</option>
                                <option value="liter">liter</option>
                                <option value="pcs">pcs</option>
                                <option value="pack">pack</option>
                                <option value="botol">botol</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">{{ __('Batas Minimum') }}</label>
                            <input type="number" step="0.01" name="batas_minimum" value="{{ old('batas_minimum', 1) }}" required class="form-input" placeholder="Contoh: 5">
                        </div>
                        <div class="flex justify-end pt-2">
                            <button type="submit" class="btn-primary">{{ __('Simpan Item') }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
