<?php

namespace Database\Factories;

use App\Http\Requests\Api\StoreContactRequest;
use App\Models\ContactMessage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ContactMessage>
 */
class ContactMessageFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<ContactMessage>
     */
    protected $model = ContactMessage::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'company' => fake()->company(),
            'phone' => fake()->phoneNumber(),
            'service' => fake()->randomElement(StoreContactRequest::OFFICIAL_SERVICES),
            'message' => fake()->paragraph(),
            'status' => ContactMessage::STATUS_UNREAD,
        ];
    }
}
