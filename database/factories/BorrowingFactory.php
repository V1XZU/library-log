<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

class BorrowingFactory extends Factory
{
    private const FIRST_NAMES = [
        'Juan', 'Jose', 'Mark', 'John', 'Michael', 'Angelo', 'Christian', 'Jericho', 'Kyle', 'Paolo',
        'Carlo', 'Joshua', 'Daniel', 'James', 'Rafael', 'Maria', 'Ana', 'Angel', 'Jasmine', 'Kristine',
        'Mary Grace', 'Princess', 'Nicole', 'Althea', 'Camille', 'Hazel', 'Jessa', 'Shaira', 'Lovely', 'Rhea',
    ];

    private const LAST_NAMES = [
        'Dela Cruz', 'Santos', 'Reyes', 'Garcia', 'Ramos', 'Mendoza', 'Bautista', 'Aquino', 'Flores', 'Torres',
        'Villanueva', 'Castillo', 'Rivera', 'Gonzales', 'Fernandez', 'Lopez', 'Navarro', 'Domingo', 'Pascual', 'Salvador',
    ];

    // first name + middle initial + last name
    private function fullName(): string
    {
        $initial = fake()->randomElement(str_split('ABCDEFGHIJKLMNOPRSTV'));

        return fake()->randomElement(self::FIRST_NAMES) . ' ' . $initial . '. ' . fake()->randomElement(self::LAST_NAMES);
    }

    public function definition(): array
    {
        $borrowed = now()->subDays(fake()->numberBetween(1, 5));

        return [
            'book_id'            => Book::factory(),
            'borrower_name'      => $this->fullName(),
            'borrower_id_number' => sprintf('%d-%05d', fake()->randomElement([221, 231, 241, 251, 261]), fake()->numberBetween(1, 2000)),
            'borrowed_at'        => $borrowed->toDateString(),
            'due_date'           => now()->addDays(fake()->numberBetween(3, 14))->toDateString(),
            'returned_at'        => null,
        ];
    }

    public function active(): static
    {
        return $this->state(fn () => []);
    }

    public function overdue(): static
    {
        return $this->state(function () {
            $borrowed = now()->subDays(fake()->numberBetween(20, 30));
            return [
                'borrowed_at' => $borrowed->toDateString(),
                'due_date'    => now()->subDays(fake()->numberBetween(2, 10))->toDateString(),
            ];
        });
    }

    public function returned(): static
    {
        return $this->state(function () {
            $borrowed = now()->subDays(fake()->numberBetween(15, 25));
            return [
                'borrowed_at' => $borrowed->toDateString(),
                'due_date'    => $borrowed->copy()->addDays(14)->toDateString(),
                'returned_at' => $borrowed->copy()->addDays(fake()->numberBetween(3, 12))->toDateString(),
            ];
        });
    }
}
