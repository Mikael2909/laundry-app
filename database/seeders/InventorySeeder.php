<?php

namespace Database\Seeders;

use App\Models\InventoryItem;
use Illuminate\Database\Seeder;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['nama_barang' => 'Deterjen Bubuk 1kg', 'satuan' => 'pcs', 'saldo_stok' => 25, 'batas_minimum' => 5],
            ['nama_barang' => 'Deterjen Cair 1L', 'satuan' => 'pcs', 'saldo_stok' => 18, 'batas_minimum' => 5],
            ['nama_barang' => 'Pewangi Pakaian 1L', 'satuan' => 'pcs', 'saldo_stok' => 15, 'batas_minimum' => 5],
            ['nama_barang' => 'Pemutih Pakaian 500ml', 'satuan' => 'pcs', 'saldo_stok' => 10, 'batas_minimum' => 3],
            ['nama_barang' => 'Pembersih Noda 250ml', 'satuan' => 'pcs', 'saldo_stok' => 8, 'batas_minimum' => 3],
            ['nama_barang' => 'Plastik Bening Packing', 'satuan' => 'pack', 'saldo_stok' => 30, 'batas_minimum' => 10],
            ['nama_barang' => 'Hanger Plastik', 'satuan' => 'pcs', 'saldo_stok' => 100, 'batas_minimum' => 20],
            ['nama_barang' => 'Kertas Nota 80mm', 'satuan' => 'pack', 'saldo_stok' => 12, 'batas_minimum' => 3],
            ['nama_barang' => 'Kertas Nota 58mm', 'satuan' => 'pack', 'saldo_stok' => 8, 'batas_minimum' => 3],
            ['nama_barang' => 'Tinta Printer EPSON', 'satuan' => 'pcs', 'saldo_stok' => 4, 'batas_minimum' => 2],
            ['nama_barang' => 'Sabun Colet', 'satuan' => 'kg', 'saldo_stok' => 10, 'batas_minimum' => 2],
            ['nama_barang' => 'Pembersih Kerak Mesin', 'satuan' => 'liter', 'saldo_stok' => 5, 'batas_minimum' => 1],
            ['nama_barang' => 'Kantong Laundry Kecil', 'satuan' => 'pcs', 'saldo_stok' => 50, 'batas_minimum' => 15],
            ['nama_barang' => 'Kantong Laundry Besar', 'satuan' => 'pcs', 'saldo_stok' => 35, 'batas_minimum' => 10],
            ['nama_barang' => 'Label Nama Perekat', 'satuan' => 'pack', 'saldo_stok' => 20, 'batas_minimum' => 5],
            ['nama_barang' => 'Stapler + Isi', 'satuan' => 'pcs', 'saldo_stok' => 6, 'batas_minimum' => 2],
            ['nama_barang' => 'Spidol Permanent', 'satuan' => 'pcs', 'saldo_stok' => 12, 'batas_minimum' => 5],
            ['nama_barang' => 'Masker Sekali Pakai', 'satuan' => 'box', 'saldo_stok' => 3, 'batas_minimum' => 1],
            ['nama_barang' => 'Sarung Tangan Karet', 'satuan' => 'pcs', 'saldo_stok' => 8, 'batas_minimum' => 3],
            ['nama_barang' => 'Kabel Tie (100 pcs)', 'satuan' => 'pack', 'saldo_stok' => 5, 'batas_minimum' => 2],
        ];

        foreach ($items as $item) {
            InventoryItem::create($item);
        }

        $this->command->info('Seeded ' . count($items) . ' inventory items.');
    }
}
