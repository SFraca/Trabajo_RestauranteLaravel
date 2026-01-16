<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cliente;
use App\Models\EmpresaDelivery;
use App\Models\Plato;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Cliente::factory(10)->create();
        EmpresaDelivery::factory(10)->create();
        Plato::factory(20)->create();
    }
}
