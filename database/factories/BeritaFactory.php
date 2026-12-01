<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class BeritaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $judul = $this->faker->unique()->sentence(mt_rand(4, 8));

        return [
            'judul' => $judul,
            'slug' => Str::slug($judul) . '-' . $this->faker->unique()->numberBetween(1000, 9999),
            'penulis' => $this->faker->name(),
            'konten' => $this->faker->paragraphs(3, true),
        ];
    }
}
