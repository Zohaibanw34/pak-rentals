<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Role::findOrCreate('admin');
        Role::findOrCreate('moderator');
        Role::findOrCreate('user');

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@pakrentals.test'],
            [
                'name' => 'PAK Rentals Admin',
                'password' => Hash::make('Admin123456'),
            ]
        );
        $admin->syncRoles(['admin']);

        $user = User::query()->updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
            ]
        );
        $user->syncRoles(['user']);

        $this->call([
            CategorySeeder::class,
        ]);
    }
}
