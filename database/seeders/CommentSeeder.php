<?php

namespace Database\Seeders;

use App\Models\Comment\Comment;
use App\Models\Post\Post;
use App\Models\User\User;
use Illuminate\Database\Seeder;

class CommentSeeder extends Seeder
{
    public function run(): void
    {
        Comment::factory()
            ->count(100)
            ->withUserAndPost()
            ->create();
    }
}
