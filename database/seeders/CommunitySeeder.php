<?php

namespace Database\Seeders;

use App\Models\Community;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CommunitySeeder extends Seeder
{
    public function run()
    {
        // Asegúrate de que existe al menos un usuario para ser owner
        $owner = User::first();

        // Si no hay usuarios, crea uno
        if (!$owner) {
            $owner = User::factory()->create();
        }

        // Crear comunidades de ejemplo
        $communities = [
            [
                'name' => 'General freire 80',
                'description' => 'Espacio de nticias y alertas internas dentro de esta comunidad',
                'owner_id' => $owner->id,
            ],
            [
                'name' => 'Toro mazote 64',
                'description' => 'Espacio de nticias y alertas internas dentro de esta comunidad',
                'owner_id' => $owner->id,
            ],
            [
                'name' => 'Gran Av 321',
                'description' => 'Espacio de nticias y alertas internas dentro de esta comunidad',
                'owner_id' => $owner->id,
            ]
        ];

        foreach ($communities as $community) {
            Community::create([
                'name' => $community['name'],
                'slug' => Str::slug($community['name']),
                'description' => $community['description'],
                'logo_path' => null, // Puedes agregar un logo por defecto si lo deseas
                'owner_id' => $community['owner_id'],
            ]);
        }
    }
}
