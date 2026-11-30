<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $demoUser = User::where('email', 'customer@demo.test')->first();

        $customers = [
            [
                'user_id' => $demoUser?->id,
                'name' => 'Budi Santoso',
                'identity_number' => '3507111204950001',
                'phone' => '081234567801',
                'address' => 'Jl. Ijen No. 12, Klojen, Malang',
                'notes' => 'Pelanggan setia komunitas Mapala',
            ],
            [
                'name' => 'Siti Nurhaliza',
                'identity_number' => '3507124508980002',
                'phone' => '081234567802',
                'address' => 'Jl. Soekarno Hatta No. 45, Lowokwaru, Malang',
                'notes' => 'Sering sewa tenda kapasitas 4 untuk camping keluarga',
            ],
            [
                'name' => 'Rizky Pratama',
                'identity_number' => '3507131902970003',
                'phone' => '081234567803',
                'address' => 'Jl. Bendungan Sigura-gura No. 8, Malang',
                'notes' => 'Pendaki Gunung Semeru & Arjuno',
            ],
            [
                'name' => 'Dewi Anggraini',
                'identity_number' => '3507146011990004',
                'phone' => '081234567804',
                'address' => 'Jl. MT Haryono Gg. 19 No. 5, Dinoyo, Malang',
                'notes' => 'Penyewa teladan, barang selalu rapi saat kembali',
            ],
            [
                'name' => 'Ahmad Fauzi',
                'identity_number' => '3507150506940005',
                'phone' => '081234567805',
                'address' => 'Jl. Borobudur No. 27, Blimbing, Malang',
                'notes' => 'Pemandu lokal rute Gunung Butak',
            ],
            [
                'name' => 'Nabila Putri',
                'identity_number' => '3507165809010006',
                'phone' => '081234567806',
                'address' => 'Jl. Veteran No. 3, Malang',
                'notes' => 'Mahasiswi pecinta alam',
            ],
            [
                'name' => 'Fajar Hidayat',
                'identity_number' => '3507172201960007',
                'phone' => '081234567807',
                'address' => 'Jl. Kawi No. 88, Malang',
                'notes' => 'Penyewa carrier dan kompor reguler',
            ],
            [
                'name' => 'Indah Lestari',
                'identity_number' => '3507185107980008',
                'phone' => '081234567808',
                'address' => 'Jl. Danau Toba No. 14, Sawojajar, Malang',
                'notes' => 'Sering sewa matras dan sleeping bag',
            ],
            [
                'name' => 'Dimas Arya',
                'identity_number' => '3507191403950009',
                'phone' => '081234567809',
                'address' => 'Jl. Candi Mendut No. 6, Malang',
                'notes' => 'Pernah kena denda ringan kompor kotor',
            ],
            [
                'name' => 'Mega Utami',
                'identity_number' => '3507204412000010',
                'phone' => '081234567810',
                'address' => 'Jl. Galunggung No. 19, Malang',
                'notes' => 'Suka sewa jaket gunung dan headlamp',
            ],
        ];

        foreach ($customers as $c) {
            Customer::updateOrCreate(['identity_number' => $c['identity_number']], $c);
        }
    }
}
