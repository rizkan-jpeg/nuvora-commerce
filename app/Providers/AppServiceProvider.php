<?php

namespace App\Providers;

use App\Services\Cart;
use App\View\Composers\CartComposer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // One cart instance per request so lines are only loaded once.
        $this->app->scoped(Cart::class, fn ($app) => new Cart($app['session.store']));
    }

    public function boot(): void
    {
        // Surface N+1 queries and silently discarded attributes during development.
        Model::shouldBeStrict(! $this->app->isProduction());

        Paginator::defaultView('components.pagination');

        View::composer('components.layouts.shop', CartComposer::class);
    }
}
