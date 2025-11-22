<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\EloquentFactories\Factory<\App\Models\Image>
 */
class ImageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // public/images に置いてあるファイル名のリスト
        $files = [
            'CoffeeMill.jpg',
            'MakeupSet.jpg',
            'melon.png',
            'Onion.jpg',
            'strawberry.png',
            'Tumbler.jpg',
        ];

        // Faker で配列からランダムに1つ選ぶ
        $fileName = $this->faker->randomElement($files);

        // DB にはファイル名だけ保存（表示するときは /storage/images/$name などで使う想定）
        return [
            'name' => $fileName,
        ];
    }
}
