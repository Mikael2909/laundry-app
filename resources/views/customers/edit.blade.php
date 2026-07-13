<x-app-layout>
    <x-slot name="header">
        <h1 class="topbar-title">{{ __('Edit Pelanggan') }}</h1>
    </x-slot>

    <div class="max-w-xl">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('customers.update', $customer) }}">
                    @csrf @method('PUT')
                    <div class="space-y-4">
                        <div>
                            <label class="form-label">{{ __('Nama') }}</label>
                            <input type="text" name="nama" value="{{ old('nama', $customer->nama) }}" required class="form-input" placeholder="{{ __('Contoh: Budi Santoso') }}">
                        </div>
                        <div>
                            <label class="form-label">{{ __('No. HP') }}</label>
                            <input type="text" name="no_hp" value="{{ old('no_hp', $customer->no_hp) }}" required class="form-input" placeholder="{{ __('Contoh: 08123456789') }}">
                        </div>
                        <div>
                            <label class="form-label">{{ __('Alamat') }}</label>
                            <textarea name="alamat" rows="3" class="form-input !h-auto !py-2" placeholder="{{ __('Contoh: Jl. Merdeka No. 123') }}">{{ old('alamat', $customer->alamat) }}</textarea>
                        </div>
                        <div class="flex justify-end pt-2">
                            <button type="submit" class="btn-primary">{{ __('Simpan Perubahan') }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
