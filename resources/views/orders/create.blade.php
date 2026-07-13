<x-app-layout>
    <x-slot name="header">
        <h1 class="topbar-title">{{ __('Buat Pesanan Baru') }}</h1>
    </x-slot>

    <div class="max-w-5xl">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('orders.store') }}" x-data="orderForm()" x-ref="orderForm">
                    @csrf

                    @if ($errors->any())
                        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                            <div class="flex items-start gap-3">
                                <i class="ti ti-alert-circle text-red-500 mt-0.5"></i>
                                <div>
                                    <p class="font-medium text-red-800 text-sm">{{ __('Terdapat kesalahan pada form') }}</p>
                                    <ul class="mt-1 text-sm text-red-600 list-disc list-inside">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div>
                            <h2 class="section-title">{{ __('Data Pelanggan') }}</h2>
                            <div class="space-y-4">
                                <div>
                                    <label class="form-label">{{ __('Cari Pelanggan') }}</label>
                                    <div class="relative">
                                        <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-sm text-[var(--text-muted)]"></i>
                                        <input type="text" x-model="searchPhone" @input.debounce="searchCustomer" placeholder="{{ __('Ketik nama atau nomor HP...') }}" class="form-input !pl-8">
                                        <input type="hidden" name="customer_id" x-model="customerId">
                                        <div x-show="searchResults.length > 0" class="absolute z-10 mt-1 w-full bg-[var(--surface-1)] border border-[var(--border)] rounded-lg shadow-lg">
                                            <template x-for="c in searchResults" :key="c.id">
                                                <div @click="selectCustomer(c)" class="px-4 py-2 hover:bg-gray-50 cursor-pointer text-sm border-b border-[var(--border)] last:border-0">
                                                    <span x-text="c.nama" class="font-medium"></span> - <span x-text="c.no_hp" class="text-[var(--text-secondary)]"></span>
                                                </div>
                                            </template>
                                        </div>
                                        @error('customer_id') <p class="form-error">{{ $message }}</p> @enderror
                                    </div>
                                </div>
                                <div>
                                    <label class="form-label">{{ __('Nama') }}</label>
                                    <input type="text" x-model="customerName" readonly class="form-input bg-gray-50">
                                </div>
                                <div>
                                    <label class="form-label">{{ __('No. HP') }}</label>
                                    <input type="text" x-model="customerPhone" readonly class="form-input bg-gray-50">
                                </div>
                                <div>
                                    <label class="form-label">{{ __('Status') }}</label>
                                    <input type="text" x-model="customerStatus" readonly class="form-input bg-gray-50">
                                </div>
                            </div>

                            <h2 class="section-title mt-6">{{ __('Layanan') }}</h2>
                            <div class="space-y-4">
                                <div>
                                    <label class="form-label">{{ __('Jenis Layanan') }}</label>
                                    <select name="service_id" x-model="serviceId" @change="calculateTotal" class="form-input">
                                        <option value="">{{ __('Pilih Layanan') }}</option>
                                        @foreach($services as $service)
                                            <option value="{{ $service->id }}" data-jenis="{{ $service->jenis }}" data-harga="{{ $service->harga_per_unit }}">
                                                {{ $service->nama_layanan }} - Rp{{ number_format($service->harga_per_unit, 0, ',', '.') }}/{{ $service->jenis === 'kiloan' ? 'kg' : 'pcs' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('service_id') <p class="form-error">{{ $message }}</p> @enderror
                                    @error('jenis_layanan') <p class="form-error">{{ $message }}</p> @enderror
                                    <input type="hidden" name="jenis_layanan" x-model="serviceType">
                                </div>
                                <div x-show="serviceType === 'kiloan'">
                                    <label class="form-label">{{ __('Berat (kg)') }}</label>
                                    <input type="number" step="0.1" name="berat_input" x-model="berat" @input="calculateTotal" class="form-input" placeholder="Contoh: 2.5">
                                    @error('berat_input') <p class="form-error">{{ $message }}</p> @enderror
                                </div>
                                <div x-show="serviceType === 'satuan'" x-cloak>
                                    <label class="form-label">{{ __('Jumlah (pcs)') }}</label>
                                    <input type="number" name="jumlah" x-model="jumlah" @input="calculateTotal" class="form-input" placeholder="Contoh: 3">
                                    @error('jumlah') <p class="form-error">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="form-label">{{ __('Catatan Khusus') }} <span class="text-[var(--text-muted)] text-xs">({{ __('opsional') }})</span></label>
                                    <textarea name="catatan" x-model="catatan" rows="3" class="form-input !h-auto !py-2" placeholder="{{ __('misal: noda berat') }}"></textarea>
                                    @error('catatan') <p class="form-error">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>

                        <div>
                            <h2 class="section-title">{{ __('Ringkasan & Nota') }}</h2>
                            <div class="bg-gray-50 rounded-lg p-5 border border-[var(--border)]">
                                <div class="space-y-3">
                                    <div class="flex justify-between text-sm">
                                        <span class="text-[var(--text-secondary)]">{{ __('Subtotal') }}</span>
                                        <span class="font-medium text-[var(--text-primary)]" x-text="'Rp ' + formatPrice(subtotal)">Rp 0</span>
                                    </div>
                                    <div class="flex justify-between text-sm" x-show="diskon > 0">
                                        <span class="text-emerald-600">{{ __('Diskon') }}</span>
                                        <span class="text-emerald-600 font-medium" x-text="'-Rp ' + formatPrice(diskon)">Rp 0</span>
                                    </div>
                                    <hr class="border-[var(--border)]">
                                    <div class="flex justify-between text-lg font-bold">
                                        <span class="text-[var(--text-primary)]">{{ __('Total') }}</span>
                                        <span class="text-[var(--text-accent)]" x-text="'Rp ' + formatPrice(total)">Rp 0</span>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-6">
                                <button type="submit" class="btn-primary w-full gap-2">
                                    <i class="ti ti-printer"></i> {{ __('Simpan & Cetak Nota') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function orderForm() {
            return {
                searchPhone: '',
                searchResults: [],
                customerId: '',
                customerName: '',
                customerPhone: '',
                customerStatus: '',
                customerDiskon: 0,
                serviceId: '',
                serviceType: '',
                serviceHarga: 0,
                catatan: '',
                berat: '',
                jumlah: '',
                subtotal: 0,
                diskon: 0,
                total: 0,
                async searchCustomer() {
                    if (this.searchPhone.length < 3) { this.searchResults = []; return; }
                    const res = await fetch(`{{ route('customers.search') }}?q=${this.searchPhone}`);
                    this.searchResults = await res.json();
                },
                selectCustomer(c) {
                    this.customerId = c.id;
                    this.customerName = c.nama;
                    this.customerPhone = c.no_hp;
                    this.customerStatus = c.status_member === 'member' ? 'Member (' + c.diskon_persen + '%)' : 'Non-Member';
                    this.customerDiskon = c.status_member === 'member' ? parseFloat(c.diskon_persen) : 0;
                    this.searchResults = [];
                    this.searchPhone = c.no_hp;
                    this.calculateTotal();
                },
                calculateTotal() {
                    const sel = document.querySelector('select[name=service_id] option:checked');
                    if (!sel || sel.value === '') { this.subtotal = 0; this.diskon = 0; this.total = 0; return; }
                    this.serviceType = sel.dataset.jenis;
                    this.serviceHarga = parseFloat(sel.dataset.harga);
                    let qty = this.serviceType === 'kiloan' ? parseFloat(this.berat || 0) : parseInt(this.jumlah || 0);
                    this.subtotal = this.serviceHarga * qty;
                    this.diskon = this.customerDiskon > 0 ? this.subtotal * (this.customerDiskon / 100) : 0;
                    this.total = this.subtotal - this.diskon;
                },
                formatPrice(val) {
                    return Number(val || 0).toLocaleString('id-ID');
                }
            }
        }
    </script>
    @endpush
</x-app-layout>
