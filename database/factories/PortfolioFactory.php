<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Portfolio;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Portfolio>
 */
class PortfolioFactory extends Factory
{
    protected $model = Portfolio::class;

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
            'big_image' => 'img/portfolio/big_' . $this->faker->numberBetween(1, 6) . '.jpg',
            'small_image' => 'img/portfolio/small_' . $this->faker->numberBetween(1, 6) . '.jpg',
            'description' => $this->faker->paragraph(4),
            'client' => $this->faker->company(),
            'category' => $this->faker->randomElement(['Web Development', 'Mobile App', 'UI/UX Design', 'Branding']),
        ];
    }
}