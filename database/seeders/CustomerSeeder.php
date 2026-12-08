<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            [
                'code' => 'CUST-001',
                'name' => 'PT Sumber Sehat Abadi',
                'address' => 'Jl. Raya Industri No. 18, Surabaya',
                'phone' => '031-5550101',
            ],
            [
                'code' => 'CUST-002',
                'name' => 'Apotek Kimia Farma Sejahtera',
                'address' => 'Jl. Ahmad Yani No. 45, Sidoarjo',
                'phone' => '031-5550102',
            ],
            [
                'code' => 'CUST-003',
                'name' => 'CV Mitra Medika Nusantara',
                'address' => 'Jl. Diponegoro No. 102, Malang',
                'phone' => '0341-5550103',
            ],
            [
                'code' => 'CUST-004',
                'name' => 'PT Karya Farma Utama',
                'address' => 'Jl. Pemuda No. 88, Semarang',
                'phone' => '024-5550104',
            ],
            [
                'code' => 'CUST-005',
                'name' => 'Toko Obat Sehat Sentosa',
                'address' => 'Jl. Gatot Subroto No. 21, Gresik',
                'phone' => '031-5550105',
            ],
        ];

        foreach ($customers as $customer) {
            Customer::updateOrCreate(
                ['code' => $customer['code']],
                $customer
            );
        }
    }
}
