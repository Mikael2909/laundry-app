<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UpdateUsernameSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        foreach ($users as $user) {
            $base = Str::slug(explode(' ', $user->name)[0], '_');
            $username = $base;
            $counter = 1;

            while (User::where('username', $username)->where('id', '!=', $user->id)->exists()) {
                $username = $base . '_' . $counter;
                $counter++;
            }

            $user->username = $username;
            $user->save();
        }

        $this->command->info('Usernames updated for ' . $users->count() . ' users.');
    }
}
