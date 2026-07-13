@props(['status' => ''])

@php
    $styles = [
        'baru' => 'bg-blue-50 text-blue-700',
        'sedang_dicuci' => 'bg-amber-50 text-amber-700',
        'siap' => 'bg-emerald-50 text-emerald-700',
        'selesai' => 'bg-green-100 text-green-800',
        'member' => 'bg-purple-50 text-purple-700',
        'non_member' => 'bg-gray-100 text-gray-700',
        'aman' => 'bg-emerald-50 text-emerald-700',
        'rendah' => 'bg-amber-50 text-amber-700',
        'habis' => 'bg-red-50 text-red-700',
        'lunas' => 'bg-emerald-50 text-emerald-700',
        'belum' => 'bg-orange-50 text-orange-700',
    ];
    $labels = [
        'baru' => 'Baru',
        'sedang_dicuci' => 'Sedang Dicuci',
        'siap' => 'Siap Diambil',
        'selesai' => 'Selesai',
        'member' => 'Member',
        'non_member' => 'Non-Member',
        'aman' => 'Aman',
        'rendah' => 'Rendah',
        'habis' => 'Habis',
        'lunas' => 'Lunas',
        'belum' => 'Belum Lunas',
    ];
    $style = $styles[$status] ?? 'bg-gray-100 text-gray-700';
    $label = $labels[$status] ?? $status;
@endphp

<span class="status-badge {{ $style }}">
    {{ $label }}
</span>
