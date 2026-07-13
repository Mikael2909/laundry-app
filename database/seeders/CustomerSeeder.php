<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            ['nama' => 'Budi Santoso', 'no_hp' => '081234567890', 'alamat' => 'Jl. Merdeka No. 45, Jakarta Pusat', 'status_member' => 'member', 'diskon_persen' => 10],
            ['nama' => 'Siti Rahmawati', 'no_hp' => '085678901234', 'alamat' => 'Jl. Sudirman Kav. 28, Jakarta Selatan', 'status_member' => 'member', 'diskon_persen' => 10],
            ['nama' => 'Ahmad Hidayat', 'no_hp' => '087890123456', 'alamat' => 'Perumahan Bumi Indah Blok A3, Bekasi', 'status_member' => 'non_member', 'diskon_persen' => 0],
            ['nama' => 'Dewi Lestari', 'no_hp' => '081345678901', 'alamat' => 'Jl. Gatot Subroto No. 12, Bandung', 'status_member' => 'member', 'diskon_persen' => 5],
            ['nama' => 'Rudi Hermawan', 'no_hp' => '082156789012', 'alamat' => 'Komplek Permata Hijau Blok C5, Tangerang', 'status_member' => 'non_member', 'diskon_persen' => 0],
            ['nama' => 'Ani Wijaya', 'no_hp' => '083267890123', 'alamat' => 'Jl. Pahlawan No. 78, Surabaya', 'status_member' => 'member', 'diskon_persen' => 10],
            ['nama' => 'Doni Prasetyo', 'no_hp' => '084378901234', 'alamat' => 'Graha Estetika Residence No. 15, Depok', 'status_member' => 'non_member', 'diskon_persen' => 0],
            ['nama' => 'Rina Marlina', 'no_hp' => '085489012345', 'alamat' => 'Jl. Diponegoro No. 33, Yogyakarta', 'status_member' => 'member', 'diskon_persen' => 5],
            ['nama' => 'Agus Setiawan', 'no_hp' => '086590123456', 'alamat' => 'Perum Grand Wisata Blok D8, Bogor', 'status_member' => 'non_member', 'diskon_persen' => 0],
            ['nama' => 'Fitri Handayani', 'no_hp' => '087601234567', 'alamat' => 'Jl. Ahmad Yani No. 56, Semarang', 'status_member' => 'member', 'diskon_persen' => 10],
            ['nama' => 'Hendra Gunawan', 'no_hp' => '088712345678', 'alamat' => 'Villa Mutiara Plaza Blok F2, BSD', 'status_member' => 'non_member', 'diskon_persen' => 0],
            ['nama' => 'Indah Permata Sari', 'no_hp' => '089823456789', 'alamat' => 'Jl. Sisingamangaraja No. 9, Medan', 'status_member' => 'member', 'diskon_persen' => 5],
            ['nama' => 'Joko Susilo', 'no_hp' => '081934567890', 'alamat' => 'Perumnas Sarijadi Blok E2, Bandung', 'status_member' => 'non_member', 'diskon_persen' => 0],
            ['nama' => 'Kartika Dewi', 'no_hp' => '082045678901', 'alamat' => 'Jl. Thamrin No. 21, Jakarta Pusat', 'status_member' => 'member', 'diskon_persen' => 10],
            ['nama' => 'Lukman Hakim', 'no_hp' => '083156789012', 'alamat' => 'Komplek Mitra Bahari Blok G3, Makassar', 'status_member' => 'non_member', 'diskon_persen' => 0],
            ['nama' => 'Mega Putri Utami', 'no_hp' => '084267890123', 'alamat' => 'Jl. Asia Afrika No. 67, Bandung', 'status_member' => 'member', 'diskon_persen' => 5],
            ['nama' => 'Nugroho Wicaksono', 'no_hp' => '085378901234', 'alamat' => 'Perumahan Citra Garden Blok H1, Malang', 'status_member' => 'non_member', 'diskon_persen' => 0],
            ['nama' => 'Oktavia Sari', 'no_hp' => '086489012345', 'alamat' => 'Jl. Pamularsih No. 14, Semarang', 'status_member' => 'member', 'diskon_persen' => 10],
            ['nama' => 'Purnomo Aji', 'no_hp' => '087590123456', 'alamat' => 'Graha Cendana Residence No. 22, Solo', 'status_member' => 'non_member', 'diskon_persen' => 0],
            ['nama' => 'Ratna Kusuma', 'no_hp' => '088601234567', 'alamat' => 'Jl. Malioboro No. 88, Yogyakarta', 'status_member' => 'member', 'diskon_persen' => 5],
            ['nama' => 'Slamet Riyadi', 'no_hp' => '089712345678', 'alamat' => 'Perum Taman Sari Blok J5, Cirebon', 'status_member' => 'non_member', 'diskon_persen' => 0],
            ['nama' => 'Tri Wahyuni', 'no_hp' => '081823456789', 'alamat' => 'Jl. Veteran No. 30, Malang', 'status_member' => 'member', 'diskon_persen' => 10],
            ['nama' => 'Umar Faruq', 'no_hp' => '082934567890', 'alamat' => 'Komplek Padjajaran Indah Blok K2, Sumedang', 'status_member' => 'non_member', 'diskon_persen' => 0],
            ['nama' => 'Vina Agustin', 'no_hp' => '083045678901', 'alamat' => 'Jl. Raya Bogor KM 28, Cibinong', 'status_member' => 'member', 'diskon_persen' => 5],
            ['nama' => 'Wahyu Nugraha', 'no_hp' => '084156789012', 'alamat' => 'Perum Bukit Indah Blok L1, Purwakarta', 'status_member' => 'non_member', 'diskon_persen' => 0],
            ['nama' => 'Yuni Astuti', 'no_hp' => '085267890123', 'alamat' => 'Jl. Kemanggisan No. 55, Jakarta Barat', 'status_member' => 'member', 'diskon_persen' => 10],
            ['nama' => 'Zainal Arifin', 'no_hp' => '086378901234', 'alamat' => 'Villa Bogor Indah Blok M3, Bogor', 'status_member' => 'non_member', 'diskon_persen' => 0],
            ['nama' => 'Bayu Aji Saputra', 'no_hp' => '087489012345', 'alamat' => 'Jl. Gajah Mada No. 72, Denpasar', 'status_member' => 'member', 'diskon_persen' => 5],
            ['nama' => 'Cahaya Putri', 'no_hp' => '088590123456', 'alamat' => 'Perumahan Pesona Khayangan, Kediri', 'status_member' => 'non_member', 'diskon_persen' => 0],
            ['nama' => 'Danang Prabowo', 'no_hp' => '089601234567', 'alamat' => 'Jl. WR Supratman No. 44, Pontianak', 'status_member' => 'member', 'diskon_persen' => 10],
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }

        $this->command->info('Seeded ' . count($customers) . ' dummy customers.');
    }
}
