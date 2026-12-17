<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::query()->firstOrNew(['email' => 'admin@fitplanner.nl']);

        $user->name = 'Admin';
        $user->password = 'FitPlanner2026!';
        $user->is_admin = true;
        $user->save();
    }
}
