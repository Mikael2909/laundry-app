@props(['items' => []])

@if($items->isNotEmpty())
    <div class="bg-red-50 border-l-4 border-red-400 p-4 rounded-lg mb-6">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="ti ti-alert-triangle text-red-400 text-lg"></i>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-red-800">{{ __('Stok Menipis') }}</h3>
                <div class="mt-2 text-sm text-red-700">
                    <ul class="list-disc space-y-1 pl-5">
                        @foreach($items as $item)
                            <li>{{ $item->nama_barang }} ({{ __('sisa') }}: {{ $item->saldo_stok }} {{ $item->satuan }})</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endif
