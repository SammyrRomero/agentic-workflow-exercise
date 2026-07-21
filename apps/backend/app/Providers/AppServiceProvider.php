<?php

namespace App\Providers;

use App\Repositories\UserRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(UserRepository::class, function () {
            return new UserRepository;
        });
    }

    public function boot(): void
    {
        Gate::define('admin', function ($user) {
            return $user->role === 'admin';
        });

        if (config('database.default') === 'sqlite') {
            try {
                DB::statement('PRAGMA journal_mode=WAL');
                DB::statement('PRAGMA busy_timeout=5000');
                DB::statement('PRAGMA synchronous=NORMAL');
            } catch (\Throwable $e) {
                // Pragma setting is best-effort; some environments may not support WAL
            }
        }
    }
}
