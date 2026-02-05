<?php

namespace Database\Seeders;

use App\Models\Theme;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $user = User::create([
            'username' => 'admin',
            'password' => Hash::make('admin'),
            'role' => 'admin',
            'nama' => 'Ika Maria Daniati',
            'alamat' => 'Sidowarek Pare',
            'no_telp' => '082233445566',
            'foto' => null,
            'kelas' => null,
            'sekolah_id' => null,
        ]);

        Theme::create([
            'logo' => 'blue',
            'navbar' => 'blue2',
            'sidebar' => 'white',
            'background' => 'bg1',
            'user_id' => $user->id,
        ]);
    }
}
