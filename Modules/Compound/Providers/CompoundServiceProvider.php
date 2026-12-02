<?php

namespace Modules\Compound\Providers;

use Illuminate\Support\ServiceProvider;

class CompoundServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->register(RouteServiceProvider::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(module_path('Compound', 'Database/Migrations'));
    }
}
