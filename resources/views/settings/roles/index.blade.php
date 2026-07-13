<x-app-layout>
    <x-slot name="header">
        <h1 class="topbar-title">{{ __('Manajemen Role & Permission') }}</h1>
    </x-slot>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg mb-4 text-sm">{{ session('success') }}</div>
    @endif

    @foreach($roles as $role)
        <div class="card mb-4">
            <div class="card-body">
                <h2 class="section-title capitalize">{{ $role->name }}</h2>
                <form method="POST" action="{{ route('settings.roles.update', $role) }}">
                    @csrf @method('PUT')

                    @foreach($permissions as $group => $groupPermissions)
                        <div class="mb-4">
                            <h3 class="text-[13px] font-semibold text-[var(--text-secondary)] uppercase tracking-wide mb-2">{{ $group }}</h3>
                            <div class="flex flex-wrap gap-3">
                                @foreach($groupPermissions as $permission)
                                    <label class="inline-flex items-center">
                                        <input type="checkbox" name="permissions[]" value="{{ $permission->name }}"
                                            {{ $role->hasPermissionTo($permission) ? 'checked' : '' }}
                                            class="rounded border-[var(--border)] text-[var(--text-accent)] shadow-sm focus:ring-[var(--text-accent)]">
                                        <span class="ml-2 text-sm text-[var(--text-primary)]">{{ $permission->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach

                    <div class="flex justify-end pt-2">
                        <button type="submit" class="btn-primary">{{ __('Simpan Permission') }}</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
</x-app-layout>
