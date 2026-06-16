<?php

namespace Database\Factories;

use App\Models\Petani;
use Illuminate\Database\Eloquent\Factories\Factory;

class LahanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'petani_id' => Petani::factory(),
            'nama_lahan' => 'Lahan ' . $this->faker->words(2, true),
            'komoditas' => $this->faker->randomElement(['padi', 'jagung', 'hortikultura']),
            'luas_lahan' => $this->faker->randomFloat(2, 0.5, 5.0),
            'latitude' => $this->faker->latitude(-7.9, -7.0),
            'longitude' => $this->faker->longitude(112.0, 113.0),
            'tanggal_tanam' => $this->faker->dateTimeBetween('-3 months', 'now'),
            'status_fase' => $this->faker->randomElement(['persiapan', 'tanam', 'pemeliharaan', 'panen']),
        ];
    }
}
