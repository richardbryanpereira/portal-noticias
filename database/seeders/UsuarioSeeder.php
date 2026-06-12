<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table("usuarios")->insert([
        [
            "nome"=> "Richard bryan",
            "email"=> "richardbryan@senac.com",
            "perfil"=> "adiministrador",
            "password" => Hash::make("123456789"),
            "created_at" => now(),
            "updated_at" => now(),
        ],
        [
            "nome"=> "alessandro",
            "email"=> "alessandro@senac.com",
            "perfil"=> "adiministrador",
            "password" => Hash::make("123456789"),
            "created_at" => now(),
            "updated_at" => now(),
        ],
    ]);
    }
}
