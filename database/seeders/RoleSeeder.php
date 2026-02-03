<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role; 
use Illuminate\Support\Facades\Hash;


class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /*
        //
        $admin = Role::create(['name'=>'ADMINISTRADOR']);

        // Crea un usuario
        User::create([
            'name'=> 'Test',
            'email'=> 'admin@test.com',
            'password'=> Hash::make('12345678')
        ])->assignRole('ADMINISTRADOR');
        */

        // Crear rol (evita duplicados)
        $admin = Role::firstOrCreate([
            'name' => 'ADMINISTRADOR'
        ]);

        // Usuario 1
        User::firstOrCreate(
            ['email' => 'admin@test.com'],
            [
                'name' => 'Test',
                'password' => Hash::make('12345678'),
            ]
        )->assignRole($admin);

        // Usuario 2
        User::firstOrCreate(
            ['email' => 'supervisor@test.com'],
            [
                'name' => 'Supervisor',
                'password' => Hash::make('12345678'),
            ]
        )->assignRole($admin);

        // Usuario 3
        User::firstOrCreate(
            ['email' => 'operador@test.com'],
            [
                'name' => 'Operador',
                'password' => Hash::make('12345678'),
            ]
        )->assignRole($admin);

        // Usuario 4
        User::firstOrCreate(
            ['email' => 'analista@test.com'],
            [
                'name' => 'Analista',
                'password' => Hash::make('12345678'),
            ]
        )->assignRole($admin);
        

    }
}
