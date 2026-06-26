<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Customer::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '+1 234 567 890',
            'address' => '123 Baker Street, Suite 4B, London, UK'
        ]);

        Customer::create([
            'name' => 'Alice Smith',
            'email' => 'alice@example.com',
            'phone' => '+1 987 654 321',
            'address' => '456 Elm Road, Apt 12, New York, NY, USA'
        ]);

        Customer::create([
            'name' => 'Bob Johnson',
            'email' => 'bob@example.com',
            'phone' => '+1 112 233 445',
            'address' => '789 Oak Avenue, California, CA, USA'
        ]);

        Customer::create([
            'name' => 'Emma Watson',
            'email' => 'emma@example.com',
            'phone' => '+33 6 555 666',
            'address' => '321 Rue de Rivoli, Paris, France'
        ]);
    }
}
