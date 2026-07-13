@props(['status' => ''])

@if ($status)
    <div class="text-sm text-emerald-600 bg-emerald-50 border border-emerald-200 rounded-lg px-4 py-3">
        {{ $status }}
    </div>
@endif
