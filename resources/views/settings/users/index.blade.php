<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <h1 class="topbar-title">{{ __('Manajemen User') }}</h1>
            @can('settings.manage-users')
                <a href="{{ route('settings.users.create') }}" class="btn-primary gap-1">
                    <i class="ti ti-plus text-sm"></i> {{ __('User Baru') }}
                </a>
            @endcan
        </div>
    </x-slot>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg mb-4 text-sm">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm">{{ session('error') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="table-wrap overflow-x-auto">
                <table>
                    <thead>
                        <tr>
                            <th>{{ __('Nama') }}</th>
                            <th>{{ __('Email') }}</th>
                            <th>{{ __('Role') }}</th>
                            <th class="text-right">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td class="font-medium">{{ $user->name }}</td>
                                <td class="text-[var(--text-secondary)]">{{ $user->email }}</td>
                                <td>
                                    @foreach($user->roles as $role)
                                        <span class="status-badge bg-[var(--bg-accent)] text-[var(--text-accent)]">{{ $role->name }}</span>
                                    @endforeach
                                </td>
                                <td class="text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('settings.users.edit', $user) }}" class="text-[13px] text-[var(--text-accent)] hover:underline font-medium">{{ __('Edit') }}</a>
                                        @if($user->id !== auth()->id())
                                            <form method="POST" action="{{ route('settings.users.destroy', $user) }}" class="inline" onsubmit="return confirm('{{ __('Hapus user ini?') }}')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="text-[13px] text-red-600 hover:underline font-medium">{{ __('Hapus') }}</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-[var(--text-muted)] py-8">{{ __('Belum ada user.') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $users->links() }}</div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-body">
            <h2 class="section-title">{{ __('Manajemen Role & Permission') }}</h2>
            <p class="text-sm text-[var(--text-secondary)] mb-4">{{ __('Atur permission untuk setiap role.') }}</p>
            <a href="{{ route('settings.roles.index') }}" class="btn-primary">{{ __('Kelola Role & Permission') }}</a>
        </div>
    </div>
</x-app-layout>
