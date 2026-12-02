<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Region;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Administrator CMedia',
            'email'    => 'admin@cmedia.net.id',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Staff Karyawan CMedia',
            'email'    => 'karyawan@cmedia.net.id',
            'password' => Hash::make('password'),
            'role'     => 'karyawan',
        ]);

        User::create([
            'name'     => 'Budi Pelanggan',
            'email'    => 'pelanggan@gmail.com',
            'password' => Hash::make('password'),
            'role'     => 'pelanggan',
        ]);

        foreach (['Pekanbaru Kota', 'Kampar / Kubang Raya', 'Siak', 'Pelalawan', 'Rokan Hulu', 'Dumai'] as $w) {
            Region::create(['nama_wilayah' => $w]);
        }

        foreach (['Home Fiber (CHIA)', 'SOHO / Bisnis (CIBRA)', 'Dedicated (CID)', 'Internet + IPTV'] as $k) {
            Category::create(['nama_kategori' => $k]);
        }
    }
}
