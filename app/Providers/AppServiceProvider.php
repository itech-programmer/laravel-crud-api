<?php

namespace App\Providers;

use App\Contracts\ApiResponseServiceInterface;
use App\Contracts\Comment\CommentRepositoryInterface;
use App\Contracts\Comment\CommentServiceInterface;
use App\Contracts\Post\PostRepositoryInterface;
use App\Contracts\Post\PostServiceInterface;
use App\Contracts\User\UserRepositoryInterface;
use App\Contracts\User\UserServiceInterface;
use App\Repositories\Comment\CommentRepository;
use App\Repositories\Post\PostRepository;
use App\Repositories\User\UserRepository;
use App\Services\ApiResponseService;
use App\Services\Comment\CommentService;
use App\Services\Post\PostService;
use App\Services\User\UserService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //User
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(UserServiceInterface::class, UserService::class);
        //Post
        $this->app->bind(PostRepositoryInterface::class, PostRepository::class);
        $this->app->bind(PostServiceInterface::class, PostService::class);
        //Comment
        $this->app->bind(CommentRepositoryInterface::class, CommentRepository::class);
        $this->app->bind(CommentServiceInterface::class, CommentService::class);
        //Response
        $this->app->bind(ApiResponseServiceInterface::class, ApiResponseService::class);
    }

    public function boot(): void
    {
        //
    }
}
