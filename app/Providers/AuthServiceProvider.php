<?php

namespace App\Providers;

//use App\Models\Post;

//use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    protected $policies=[
       'APP\Models\Post'=>'App\Policies\PostPolicy',
    ];
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
//$this->registerPolicies();
    }
}
