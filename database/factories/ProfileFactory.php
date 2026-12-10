<?php

namespace Database\Factories;

use App\Models\Profile;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
/**
 * @extends Factory<Profile>
 */
class ProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id'=>User::inRandomOrder()->first()->id,
            'phone'=>fake()->phoneNumber,
            'address'=>fake()->address,
            'image'=>fake()->imageUrl,
            'date_of_birth'=>fake()->date,
            'bio'=>fake()->paragraph,
            'updated_at'=>fake()->dateTime,
            'created_at'=>fake()->dateTime,
            
        ];
    }
}
