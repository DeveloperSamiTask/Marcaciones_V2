<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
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
        Gate::define('ver-reportes', static function (User $user): bool {
            $rol = (int) $user->rol_id;

            return in_array($rol, [1, 2, 4], true)
                || ($rol === 5 && (bool) $user->estado
                    && (int) $user->getKey() === 58
                    && (int) $user->empleado_id === 12188);
        });

        Gate::define('ver-amonestaciones', static fn (User $user): bool =>
            in_array((int) $user->rol_id, [1, 2], true)
        );
    }
}
