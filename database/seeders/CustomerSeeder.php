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
                'name'    => 'Al Noor Trading',
                'name_ar' => 'شركة النور للتجارة',
                'email'   => 'info@alnoor-trading.com',
                'phone'   => '+966501234567',
                'address' => 'King Fahd Road, Riyadh, Saudi Arabia',
            ],
            [
                'name'    => 'Al Fajr Foundation',
                'name_ar' => 'مؤسسة الفجر',
                'email'   => 'contact@alfajr-foundation.org',
                'phone'   => '+966509876543',
                'address' => 'Olaya District, Riyadh, Saudi Arabia',
            ],
            [
                'name'    => 'Mohammed Abdullah',
                'name_ar' => 'محمد عبدالله',
                'email'   => 'mohammed.abdullah@example.com',
                'phone'   => '+966555112233',
                'address' => 'Al Malaz, Riyadh, Saudi Arabia',
            ],
        ];

        foreach ($customers as $data) {
            Customer::create($data);
        }
    }
}
