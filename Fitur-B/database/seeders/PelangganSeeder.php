<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Budi Santoso', 'budi@example.com', '081200000001', 'L', 'Jl. Mawar 1, Kota Bandung'],
            ['Siti Rahma', 'siti@example.com', '081200000002', 'P', 'Jl. Melati 2, Kota Semarang'],
            ['Andi Wijaya', 'andi@example.com', '081200000003', 'L', 'Jl. Kenanga 3, Kota Surabaya'],
            ['Dewi Lestari', 'dewi@example.com', '081200000004', 'P', 'Jl. Anggrek 4, Jakarta Selatan'],
            ['Rudi Hartono', 'rudi@example.com', '081200000005', 'L', 'Jl. Dahlia 5, Kota Medan'],
        ];

        foreach ($data as [$nama, $email, $hp, $gender, $alamat]) {
            $user = User::updateOrCreate(['email' => $email], [
                'name' => $nama,
                'password' => Hash::make('password'),
            ]);
            $user->profile()->updateOrCreate([], ['phone_number' => $hp, 'gender' => $gender]);
            $user->addresses()->updateOrCreate(['full_address' => $alamat], [
                'recipient_name' => $nama,
                'phone_number' => $hp,
            ]);
        }
    }
}