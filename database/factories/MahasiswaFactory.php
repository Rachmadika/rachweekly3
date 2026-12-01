<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class MahasiswaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'nama' => $this->faker->name(),
            'nim' => $this->faker->unique()->numerify('1324252####'),
            'prodi' => $this->faker->randomElement([
                'Teknologi Informasi',
                'Sistem Informasi',
                'Teknik Komputer',
            ]),
            'email' => $this->faker->unique()->safeEmail(),
            'nohp' => $this->faker->numerify('62812#######'),
            'foto' => 'images/mahasiswa/' . $this->faker->slug() . '.jpg',
        ];
    }
}
