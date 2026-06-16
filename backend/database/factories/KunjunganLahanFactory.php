<?php

namespace Database\Factories;

use App\Models\Lahan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class KunjunganLahanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'lahan_id' => Lahan::factory(),
            'user_id' => User::factory(),
            'tanggal_kunjungan' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'kondisi_lahan' => $this->faker->sentence(10),
            'catatan_lapangan' => $this->faker->paragraph(),
            'foto_dokumentasi' => null,
            'status_tindak_lanjut' => $this->faker->randomElement(['aman', 'perlu pemantauan', 'perlu tindakan']),
        ];
    }
}
