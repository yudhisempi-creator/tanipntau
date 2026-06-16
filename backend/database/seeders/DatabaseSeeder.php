<?php

namespace Database\Seeders;

use App\Models\Petani;
use App\Models\Lahan;
use App\Models\KunjunganLahan;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
        ]);

        $petugas = User::where('role', 'petugas')->first();
        $admin = User::where('role', 'admin')->first();

        Petani::factory(10)->create()->each(function ($petani) use ($petugas, $admin) {
            Lahan::factory(2)->create(['petani_id' => $petani->id])->each(function ($lahan) use ($petugas, $admin) {
                KunjunganLahan::factory(2)->create([
                    'lahan_id' => $lahan->id,
                    'user_id' => rand(0, 1) ? $petugas->id : $admin->id
                ]);
            });
        });
    }
}
