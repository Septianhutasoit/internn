<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Vehicle;
use App\Models\Driver;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat User Admin (Yang input booking)
        User::create([
            'name' => 'Admin Gudang',
            'email' => 'admin@mail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 2. Buat User Approver Level 1 (Manager)
        User::create([
            'name' => 'Manager Operasional',
            'email' => 'manager@mail.com',
            'password' => Hash::make('password'),
            'role' => 'approver',
            'approval_level' => 1,
        ]);

        // 3. Buat User Approver Level 2 (Head of Office)
        User::create([
            'name' => 'Kepala Kantor',
            'email' => 'head@mail.com',
            'password' => Hash::make('password'),
            'role' => 'approver',
            'approval_level' => 2,
        ]);

        // 4. Buat Beberapa Kendaraan
        Vehicle::create(['name' => 'Toyota Avanza', 'plate_number' => 'B 1234 ABC', 'type' => 'owned', 'status' => 'available']);
        Vehicle::create(['name' => 'Mitsubishi Fuso', 'plate_number' => 'L 9999 XYZ', 'type' => 'rented', 'status' => 'available']);

        // 5. Buat Beberapa Driver
        Driver::create(['name' => 'Budi Sudarsono', 'phone' => '08123456789']);
        Driver::create(['name' => 'Slamet Kopling', 'phone' => '08987654321']);
    }
}