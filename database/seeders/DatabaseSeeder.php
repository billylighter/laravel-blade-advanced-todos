<?php

namespace Database\Seeders;

use App\Models\Status;
use App\Models\Tag;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('qwerty123'),
        ]);

        Status::factory()->count(4)->create();
        Tag::factory()->count(6)->create();

        Task::factory()->for($user)->count(20)->create()->each(function ($task) {
            $tags = Tag::inRandomOrder()->take(rand(2, 4))->pluck('id');
            $task->tags()->attach($tags);
        });
    }
}
