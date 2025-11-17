<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Team;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Team>
 */
class TeamFactory extends Factory
{
    protected $model = Team::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->name(),
            'sub_title' => $this->faker->jobTitle(),
            'image' => 'img/team/' . $this->faker->numberBetween(1, 4) . '.jpg',
            'twitter' => 'https://twitter.com/' . $this->faker->userName(),
            'facebook' => 'https://facebook.com/' . $this->faker->userName(),
            'linkedin' => 'https://linkedin.com/in/' . $this->faker->userName(),
        ];
    }
}