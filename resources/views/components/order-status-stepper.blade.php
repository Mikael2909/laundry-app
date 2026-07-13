@props(['currentStatus' => '', 'orderId' => null])

@php
    $steps = [
        'baru' => ['label' => 'Baru', 'color' => 'blue', 'bg' => 'bg-blue-500'],
        'sedang_dicuci' => ['label' => 'Sedang Dicuci', 'color' => 'amber', 'bg' => 'bg-amber-500'],
        'siap' => ['label' => 'Siap Diambil', 'color' => 'emerald', 'bg' => 'bg-emerald-500'],
        'selesai' => ['label' => 'Selesai', 'color' => 'green', 'bg' => 'bg-green-700'],
    ];
    $statuses = array_keys($steps);
    $currentIndex = array_search($currentStatus, $statuses);
@endphp

<ol class="flex items-center w-full">
    @foreach($steps as $key => $step)
        @php
            $stepIndex = array_search($key, $statuses);
            $completed = $stepIndex <= $currentIndex;
            $current = $key === $currentStatus;
            $bgColor = $completed ? $step['bg'] : 'bg-gray-200';
            $textColor = $completed ? 'text-' . $step['color'] . '-700' : 'text-gray-400';
        @endphp
        <li class="flex w-full items-center {{ $key !== 'selesai' ? 'after:content-[\'\'] after:w-full after:h-0.5 after:border-b after:border-gray-200 after:border-1 after:hidden sm:after:inline-block' : '' }}">
            <div class="flex items-center {{ $textColor }}">
                <span class="flex items-center justify-center w-8 h-8 {{ $bgColor }} text-white rounded-full shrink-0 text-sm font-medium">
                    @if($completed && !$current)
                        <i class="ti ti-check text-sm"></i>
                    @else
                        <span>{{ $stepIndex + 1 }}</span>
                    @endif
                </span>
                <span class="ml-2 text-sm {{ $current ? 'font-medium text-[var(--text-primary)]' : $textColor }}">
                    {{ $step['label'] }}
                </span>
            </div>
        </li>
    @endforeach
</ol>
