<?php

namespace App\Providers;

use App\Events\PostCreatedEvent;
use App\Listeners\PostCreatedEventListener;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Support\ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    //public function register(): void
    //{
        //
    //}
protected $listen=[
    Registered::class=>[
        SendEmailVerificationNotification::class,

    ],
    PostCreatedEvent::class=>[
        PostCreatedEventListener::class,
    ],
];
    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
