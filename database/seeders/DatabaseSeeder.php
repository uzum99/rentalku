<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Barang;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@rentalku.test'],
            ['name' => 'Admin RentalKu', 'password' => Hash::make('password')]
        );

        Barang::firstOrCreate(
            ['nama_barang' => 'Kamera DSLR'],
            ['deskripsi' => 'Kamera untuk dokumentasi kegiatan.', 'tarif' => 150000, 'stok' => 5, 'foto' => null]
        );
    }
}
