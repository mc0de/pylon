<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->runLocal();
    }

    protected function runLocal(): void
    {
        if (! app()->isLocal()) {
            return;
        }

        $user = User::factory()->create([
            'name'  => 'Test User',
            'email' => 'test@example.com',
        ]);

        $user->is_admin = true;
        $user->save();

        $this->call([
            CatSeeder::class,
        ]);
    }
}
