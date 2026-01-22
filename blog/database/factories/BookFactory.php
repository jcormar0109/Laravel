<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Book;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'isbn13' => $this->generateIsbn13(),
            'title' => fake()->words(3, true),
            'pages' => fake()->numberBetween(100, 1500),
            'price' => fake()->numberBetween(5, 70),
            'tax' => 4,
            'stock' => fake()->numberBetween(0, 100),
            'image' => "book.png",
        ];
    }

    /**
     * Genera un ISBN-13 válido (con dígito de control real)
     */
    private function generateIsbn13(): string
    {
        // Prefijo ISBN válido
        $isbn = fake()->randomElement(['978', '979']);

        // Añadimos 9 dígitos más (total 12)
        for ($i = 0; $i < 9; $i++) {
            $isbn .= fake()->numberBetween(0, 9);
        }

        // Calcular dígito de control
        $sum = 0;
        for ($i = 0; $i < 12; $i++) {
            $digit = (int)$isbn[$i];
            $sum += ($i % 2 === 0) ? $digit : $digit * 3;
        }

        $checkDigit = (10 - ($sum % 10)) % 10;

        return $isbn . $checkDigit;
    }
}
