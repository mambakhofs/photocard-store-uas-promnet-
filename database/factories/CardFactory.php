<?php

namespace Database\Factories;

use App\Models\Grup;
use Illuminate\Database\Eloquent\Factories\Factory;

class CardFactory extends Factory
{
    /**
     * "Cetakan" satu data card palsu.
     */
    public function definition(): array
    {
        $grup = Grup::inRandomOrder()->first();

        return [
            'grup_id' => $grup?->id,
            'code' => strtoupper(fake()->bothify('PC-###??')),
            'nama_member' => fake()->firstName(),
            'nama_grup' => $grup?->nama_grup ?? fake()->randomElement(['NCT', 'LNGSHOT', 'ANIME', 'DONGHUA', 'THAI']),
            'album_era' => fake()->randomElement(['Fact Check', '2 Baddies', 'Sticker', 'Ay-Yo', 'Walk']),
            'harga' => fake()->numberBetween(50, 300) * 1000,
            'gambar' => 'card/' . fake()->numberBetween(1, 6) . '.png',
            'stok' => fake()->numberBetween(0, 15),
            'supplier' => fake()->randomElement(['Ktown4u', 'Weverse Shop', 'Makestar', 'Withmuu', 'Soundwave']),
        ];
    }
}