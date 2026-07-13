@props(['activities' => []])

@if($activities->isEmpty())
    <p class="text-sm text-[var(--text-muted)]">Belum ada aktivitas.</p>
@else
    <div class="relative">
        <div class="absolute left-3.5 top-0 bottom-0 w-px bg-[var(--border)]"></div>
        <ul class="space-y-4">
            @foreach($activities as $activity)
                <li class="relative pl-10">
                    <div class="absolute left-2.5 top-1 w-2.5 h-2.5 rounded-full bg-[var(--border)] border-2 border-[var(--surface-2)]"></div>
                    <div>
                        <p class="text-sm text-[var(--text-primary)]">
                            <span class="font-medium">{{ $activity->causer?->name ?? 'System' }}</span>
                            {{ $activity->description }}
                        </p>
                        @if($activity->properties && $activity->properties->has('old'))
                            <div class="mt-1 text-xs text-[var(--text-secondary)] space-y-0.5">
                                @foreach($activity->properties['old'] ?? [] as $attr => $oldValue)
                                    @php $newValue = $activity->properties['attributes'][$attr] ?? ''; @endphp
                                    <span class="block">{{ $attr }}: <span class="line-through text-red-500">{{ $oldValue }}</span> &rarr; <span class="text-emerald-600">{{ $newValue }}</span></span>
                                @endforeach
                            </div>
                        @endif
                        <p class="mt-0.5 text-xs text-[var(--text-muted)]">{{ $activity->created_at->diffForHumans() }}</p>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
@endif
