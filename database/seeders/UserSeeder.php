<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
class UserSeeder extends Seeder
{
    public function run(): void
    {
        // A fresh database receives exactly one profile, matching the assessment.
        User::query()->updateOrCreate(['username' => 'admin_reign'], [
            'full_name' => 'Adrien Russel Tan', 'email' => 'adrien.tan@example.com',
        ]);
    }
}
