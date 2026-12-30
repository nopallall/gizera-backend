<?php

namespace Database\Factories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Client>
 */
class ClientFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->company(),
            'logo' => 'clients/'.$this->faker->slug().'.png',
            'website_url' => $this->faker->optional()->url(),
            'display_order' => 0,
            'is_active' => true,
        ];
    }
}
