<?php

namespace Database\Seeders;

use App\Models\Adoption;
use App\Models\Category;
use App\Models\Pet;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => 'password',
            'role' => 'admin',
            'phone' => '081200000000',
            'address' => 'Banjarbaru',
        ]);

        $user = User::create([
            'name' => 'Budi',
            'email' => 'user@example.com',
            'password' => 'password',
            'role' => 'user',
            'phone' => '081211111111',
            'address' => 'Banjarmasin',
        ]);

        $kucing  = Category::create(['name' => 'Kucing',  'slug' => 'kucing']);
        $anjing  = Category::create(['name' => 'Anjing',  'slug' => 'anjing']);
        $kelinci = Category::create(['name' => 'Kelinci', 'slug' => 'kelinci']);

        $pets = [
            [$kucing->id,  'Mimi',  2, 'Betina', 'Kucing anggora yang manja dan suka bermain.'],
            [$kucing->id,  'Oyen',  1, 'Jantan', 'Kucing oren aktif dan ramah dengan anak-anak.'],
            [$anjing->id,  'Bruno', 3, 'Jantan', 'Anjing golden yang setia dan sudah divaksin.'],
            [$anjing->id,  'Luna',  2, 'Betina', 'Anjing kecil yang pintar dan mudah dilatih.'],
            [$kelinci->id, 'Bunny', 1, 'Betina', 'Kelinci putih yang lucu dan jinak.'],
        ];

        foreach ($pets as [$categoryId, $name, $age, $gender, $description]) {
            Pet::create([
                'category_id' => $categoryId,
                'name' => $name,
                'age' => $age,
                'gender' => $gender,
                'description' => $description,
                'status' => 'available',
            ]);
        }

        Adoption::create([
            'user_id' => $user->id,
            'pet_id' => 1,
            'reason' => 'Saya suka kucing dan siap merawatnya.',
            'status' => 'pending',
        ]);
    }
}