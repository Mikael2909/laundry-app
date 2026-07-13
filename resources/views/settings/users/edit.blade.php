<x-app-layout>
    <x-slot name="header">
        <h1 class="topbar-title">{{ __('Edit User') }}: {{ $user->name }}</h1>
    </x-slot>

    <div class="max-w-xl">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('settings.users.update', $user) }}">
                    @csrf @method('PUT')
                    <div class="space-y-4">
                        <div>
                            <label class="form-label">{{ __('Nama') }}</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="form-input" placeholder="Contoh: Ahmad Fauzi">
                        </div>
                        <div>
                            <label class="form-label">{{ __('Email') }}</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="form-input" placeholder="Contoh: ahmad@laundry.com">
                        </div>
                        <div>
                            <label class="form-label">{{ __('Password') }} <span class="text-[var(--text-muted)] font-normal">({{ __('kosongkan jika tidak diubah') }})</span></label>
                            <input type="password" name="password" class="form-input" placeholder="Min. 8 karakter">
                        </div>
                        <div>
                            <label class="form-label">{{ __('Role') }}</label>
                            <select name="role" required class="form-input">
                                @foreach($roles as $role)
                                    <option value="{{ $role->name }}" @selected($user->hasRole($role->name))>{{ ucfirst($role->name) }}</option>
                                @endforeach
                            </select>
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
