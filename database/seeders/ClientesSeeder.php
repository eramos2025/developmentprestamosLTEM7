<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ClientesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

  $now = Carbon::now();
  $anio   = $now->year;        // 2025
  $mes    = $now->month;       // 3

        DB::table('clientes')->insert([
            [
                'nro_documento' => '42351789',
                'nombre' => 'María',
                'apellido' => 'Gutiérrez',
                'codigo' => sprintf('EMP%04d%02d%03d', $anio, $mes, 1),
                //'fecha_nacimiento' => '1988-05-12',
                //'genero' => 'F',
                //'estado_civil' => 'Soltera',
                'email' => 'maria.gutierrez@gmail.com',
                'telefono' => '987456321',
                'departamento' => 'Lima',
                'provincia' => 'Lima',
                'distrito' => 'San Miguel',
                'direccion' => 'Av. La Marina 1450',
                'ocupacion' => 'Contadora',
                'ing_mensual' => 3500.00,
                'comentarios' => 'Cliente puntual en pagos con historial crediticio favorable.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nro_documento' => '74851236',
                'nombre' => 'Luis',
                'apellido' => 'Salazar',
                'codigo' => sprintf('EMP%04d%02d%03d', $anio, $mes, 2),
                //'fecha_nacimiento' => '1990-11-30',
                //'genero' => 'M',
                //'estado_civil' => 'Casado',
                'email' => 'luis.salazar@hotmail.com',
                'telefono' => '999741258',
                'departamento' => 'Arequipa',
                'provincia' => 'Arequipa',
                'distrito' => 'Cercado',
                'direccion' => 'Calle Castilla 210',
                'ocupacion' => 'Ingeniero Civil',
                'ing_mensual' => 5200.00,
                'comentarios' => '',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nro_documento' => '50623981',
                'nombre' => 'Carla',
                'apellido' => 'Paredes',
                'codigo' => sprintf('EMP%04d%02d%03d', $anio, $mes, 3),
                //'fecha_nacimiento' => '1995-03-22',
                //'genero' => 'F',
                //'estado_civil' => 'Soltera',
                'email' => 'carla.paredes@gmail.com',
                'telefono' => '963258741',
                'departamento' => 'Cusco',
                'provincia' => 'Cusco',
                'distrito' => 'Wanchaq',
                'direccion' => 'Urb. Magisterial A-32',
                'ocupacion' => 'Administradora',
                'ing_mensual' => 2800.00,
                'comentarios' => '',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nro_documento' => '72639415',
                'nombre' => 'Jorge',
                'apellido' => 'Ramos',
                'codigo' => sprintf('EMP%04d%02d%03d', $anio, $mes, 4),
                //'fecha_nacimiento' => '1984-09-17',
                //'genero' => 'M',
                //'estado_civil' => 'Casado',
                'email' => 'jorge.ramos@gmail.com',
                'telefono' => '987321654',
                'departamento' => 'Piura',
                'provincia' => 'Piura',
                'distrito' => 'Castilla',
                'direccion' => 'Av. Grau 1020',
                'ocupacion' => 'Técnico Electricista',
                'ing_mensual' => 2400.00,
                'comentarios' => '',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nro_documento' => '41563297',
                'nombre' => 'Ana',
                'apellido' => 'Fernández',
                'codigo' => sprintf('EMP%04d%02d%03d', $anio, $mes, 5),
                //'fecha_nacimiento' => '1992-01-05',
                //'genero' => 'F',
                //'estado_civil' => 'Soltera',
                'email' => 'ana.fernandez@gmail.com',
                'telefono' => '956147258',
                'departamento' => 'La Libertad',
                'provincia' => 'Trujillo',
                'distrito' => 'Victor Larco',
                'direccion' => 'Calle Los Laureles 120',
                'ocupacion' => 'Diseñadora Gráfica',
                'ing_mensual' => 3100.00,
                'comentarios' => '',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

    }
}
