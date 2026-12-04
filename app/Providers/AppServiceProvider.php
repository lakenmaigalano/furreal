<?php

namespace App\Providers;
use App\Models\Pet;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Model;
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
        Model::preventLazyLoading(! $this->app->isProduction());

        Gate::define('access-admin', fn (User $user) => $user->is_admin);

        // Owner of the pet or an admin
        Gate::define('manage-pet', fn (User $user, Pet $pet) =>
            $user->is_admin || $pet->user_id === $user->id
        );
    }
}
