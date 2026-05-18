<?php

namespace App\Providers;

use App\Models\Antrian;
use App\Policies\AntrianPolicy;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(Antrian::class, AntrianPolicy::class);
    }
}