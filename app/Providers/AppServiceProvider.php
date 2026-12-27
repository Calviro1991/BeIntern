<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

        \Illuminate\Support\Facades\Gate::policy(
            \App\Models\User::class,
            \App\Policies\UserPolicy::class
        );

        \Illuminate\Support\Facades\Event::listen(
            \Illuminate\Auth\Events\Login::class,
            function ($event) {

                $user = $event->user;

                if ($user instanceof \App\Models\User) {

                    if (request()->hasSession()) {
                        request()->session()->put(
                            'user_session_version',
                            $user->session_version
                        );
                    }

                    $user->forceFill([
                        'last_login_at' => now(),
                        'last_login_ip' => request()->ip(),
                    ])->save();
                }
            }
        );
    }
}
