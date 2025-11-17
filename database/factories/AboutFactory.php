<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\About;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\About>
 */
class AboutFactory extends Factory
{
    protected $model = About::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(3),
            'sub_title' => $this->faker->sentence(5),
            'image' => 'img/about/' . $this->faker->numberBetween(1, 3) . '.jpg',
            'description' => $this->faker->paragraph(6),
        ];
    }
}