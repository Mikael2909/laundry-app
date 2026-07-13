<x-app-layout>
    <x-slot name="header">
        <h1 class="topbar-title">{{ __('Tambah User Baru') }}</h1>
    </x-slot>

    <div class="max-w-xl">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('settings.users.store') }}">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="form-label">{{ __('Nama') }}</label>
                            <input type="text" name="name" value="{{ old('name') }}" required class="form-input" placeholder="Contoh: Ahmad Fauzi">
                            @error('name') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="form-label">{{ __('Email') }}</label>
                            <input type="email" name="email" value="{{ old('email') }}" required class="form-input" placeholder="Contoh: ahmad@laundry.com">
                            @error('email') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="form-label">{{ __('Password') }}</label>
                            <input type="password" name="password" required class="form-input" placeholder="Min. 8 karakter">
                            @error('password') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="form-label">{{ __('Role') }}</label>
                            <select name="role" required class="form-input">
                                <option value="">{{ __('Pilih Role') }}</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->name }}" @selected(old('role') === $role->name)>{{ ucfirst($role->name) }}</option>
                                @endforeach
                            </select>
                            @error('role') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                        <div class="flex justify-end pt-2">
                            <button type="submit" class="btn-primary">{{ __('Simpan User') }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
