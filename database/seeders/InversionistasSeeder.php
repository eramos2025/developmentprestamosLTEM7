<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class InversionistasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
     $now = Carbon::now();
     $anio   = $now->year;        // 2025
     $mes    = $now->month;       // 3

        DB::table('inversionistas')->insert([
            [
                'nro_documento' => '41257894',
                'nombre' => 'Ricardo',
                'apellido' => 'Mendoza',
                'codigo' => sprintf('INV%04d%02d%03d', $anio, $mes, 1),
                //'fecha_nacimiento' => '1980-04-18',
                //'genero' => 'M',
                'estado_civil' => 'C',
                'email' => 'ricardo.mendoza@gmail.com',
                'telefono' => '987654321',
                'departamento' => 'Lima',
                'provincia' => 'Lima',
                'distrito' => 'Miraflores',
                'direccion' => 'Av. Pardo 550',
                'ocupacion' => 'Empresario',
                'monto_inversion' => 15000.00,
                'comentarios' => 'Inversiones constantes en negocios',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nro_documento' => '72145698',
                'nombre' => 'Sofía',
                'apellido' => 'Valdivia',
                'codigo' => sprintf('INV%04d%02d%03d', $anio, $mes, 2),
                //'fecha_nacimiento' => '1987-07-25',
                //'genero' => 'F',
                'estado_civil' => 'S',
                'email' => 'sofia.valdivia@hotmail.com',
                'telefono' => '945213687',
                'departamento' => 'Arequipa',
                'provincia' => 'Arequipa',
                'distrito' => 'Yanahuara',
                'direccion' => 'Calle Misti 230',
                'ocupacion' => 'Abogada',
                'monto_inversion' => 12000.00,
                'comentarios' => 'Busca proyectos con retorno rápido',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nro_documento' => '50987412',
                'nombre' => 'Héctor',
                'apellido' => 'Lagos',
                'codigo' => sprintf('INV%04d%02d%03d', $anio, $mes, 3),
                //'fecha_nacimiento' => '1975-02-10',
                //'genero' => 'M',
                'estado_civil' => 'C',
                'email' => 'hector.lagos@gmail.com',
                'telefono' => '998741236',
                'departamento' => 'Lambayeque',
                'provincia' => 'Chiclayo',
                'distrito' => 'La Victoria',
                'direccion' => 'Av. Salaverry 760',
                'ocupacion' => 'Comerciante',
                'monto_inversion' => 18000.00,
                'comentarios' => 'Interés en préstamos productivos',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nro_documento' => '73652148',
                'nombre' => 'Elena',
                'apellido' => 'Córdova',
                'codigo' => sprintf('INV%04d%02d%03d', $anio, $mes, 4),
                //'fecha_nacimiento' => '1989-12-03',
                //'genero' => 'F',
                'estado_civil' => 'S',
                'email' => 'elena.cordova@gmail.com',
                'telefono' => '954789123',
                'departamento' => 'Junín',
                'provincia' => 'Huancayo',
                'distrito' => 'El Tambo',
                'direccion' => 'Jr. Real 1455',
                'ocupacion' => 'Médica',
                'monto_inversion' => 14000.00,
                'comentarios' => 'Prepara inversión anual',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nro_documento' => '45682319',
                'nombre' => 'Daniel',
                'apellido' => 'Quispe',
                'codigo' => sprintf('INV%04d%02d%03d', $anio, $mes, 5),
                //'fecha_nacimiento' => '1983-08-20',
                //'genero' => 'M',
                'estado_civil' => 'C',
                'email' => 'daniel.quispe@yahoo.com',
                'telefono' => '987159357',
                'departamento' => 'Puno',
                'provincia' => 'Puno',
                'distrito' => 'Cercado',
                'direccion' => 'Av. Titicaca 300',
                'ocupacion' => 'Ingeniero de Sistemas',
                'monto_inversion' => 13000.00,
                'comentarios' => 'Interesado en diversificación',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
