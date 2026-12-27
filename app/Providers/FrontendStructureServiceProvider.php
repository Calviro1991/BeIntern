<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class FrontendStructureServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->app->make('view.finder')
            ->addLocation(resource_path('views/admin'));
    }
}