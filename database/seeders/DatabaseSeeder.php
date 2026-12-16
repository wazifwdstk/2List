<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Demo User',
            'email' => 'demo@2list.test',
            'password' => bcrypt('password'),
        ]);

        $work = $user->categories()->create(['name' => 'Work', 'color' => '#2563eb']);
        $personal = $user->categories()->create(['name' => 'Personal', 'color' => '#16a34a']);

        $user->notes()->create([
            'category_id' => $work->id,
            'title' => 'Prepare sprint report',
            'content' => 'Summarise progress for BICS 2306 documentation.',
            'is_pinned' => true,
        ]);
        $user->notes()->create([
            'category_id' => $personal->id,
            'title' => 'Groceries',
            'content' => 'Eggs, rice, milk.',
        ]);
        $user->notes()->create([
            'title' => 'Uncategorised idea',
            'content' => 'This note has no category.',
        ]);
    }
}
