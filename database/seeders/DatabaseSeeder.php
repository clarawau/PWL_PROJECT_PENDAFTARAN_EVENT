<?php

namespace Database\Seeders;


use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
   public function run(): void
{
    User::forceCreate([
        'name' => 'Admin',
        'email' => 'admin@example.com',
        'password' => Hash::make('password'),
        'role' => 'admin',
    ]);

    User::forceCreate([
        'name' => 'User Biasa',
        'email' => 'user@example.com',
        'password' => Hash::make('password'),
        'role' => 'user',
    ]);

    $seminar = Category::create(['name' => 'Seminar', 'description' => 'Seminar dan talkshow']);
    $workshop = Category::create(['name' => 'Workshop', 'description' => 'Pelatihan praktik']);

    Event::create([
        'category_id' => $seminar->id,
        'title' => 'Seminar Teknologi Web',
        'description' => 'Pengenalan tren pengembangan web terbaru.',
        'date' => now()->addDays(10),
        'location' => 'Aula Kampus',
        'quota' => 100,
    ]);

    Event::create([
        'category_id' => $workshop->id,
        'title' => 'Workshop Laravel untuk Pemula',
        'description' => 'Belajar membuat aplikasi pertama dengan Laravel.',
        'date' => now()->addDays(20),
        'location' => 'Lab Komputer 2',
        'quota' => 40,
    ]);
}
}
