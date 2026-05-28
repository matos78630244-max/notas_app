<?php

namespace Database\Factories;

use App\Models\Nota;
use Illuminate\Database\Eloquent\Factories\Factory;

class NotaFactory extends Factory<Nota>
{
    protected $model = Nota::class;
    public function definition(): array
    {
        return [
            'titulo'    => fake()->sentence(4),
            'contenido' => fake()->paragraph(3),
            'categoria' => fake()->randomElement([
                                'Personal', 'Trabajo',
                                'Estudio', 'Ideas',
                            ]),
            'fijada'    => fake()->boolean(25),
        ];
    }
}