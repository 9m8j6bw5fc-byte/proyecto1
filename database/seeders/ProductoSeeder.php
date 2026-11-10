<?php
namespace Database\Seeders;
use App\Models\Producto;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        Producto::create([
            'nombre' => 'Computador portátil',
            'descripcion' => 'Equipo portátil para estudio y trabajo.',
            'precio' => 2500000,
            'stock' => 5,
        ]);
        Producto::create([
            'nombre' => 'Teclado',
            'descripcion' => 'Teclado para computador con conexión USB.',
            'precio' => 85000,
            'stock' => 12,
        ]);
        Producto::create([
            'nombre' => 'Mouse',
            'descripcion' => 'Mouse óptico con conexión USB.',
            'precio' => 45000,
            'stock' => 20,
        ]);
    }
}

