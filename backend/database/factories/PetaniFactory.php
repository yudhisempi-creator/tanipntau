<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PetaniFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama_petani' => $this->faker->name(),
            'nik_dummy' => $this->faker->numerify('################'),
            'alamat' => $this->faker->address(),
            'desa' => $this->faker->city(),
            'kecamatan' => $this->faker->city(),
            'nomor_hp_dummy' => $this->faker->phoneNumber(),
            'status_aktif' => true,
        ];
    }
}
