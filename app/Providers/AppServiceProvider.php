<?php

namespace App\Providers;

use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    private const ALLOWED_PER_PAGE = [10, 20, 30, 100];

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
        // The framework's default pagination view is styled for Tailwind,
        // which this app doesn't load (Bootstrap 5 only) -- without this,
        // ->links() renders unstyled Tailwind utility classes that browsers
        // fall back to plain oversized links for.
        Paginator::useBootstrapFive();

        Request::macro('perPage', function (int $default = 10): int {
            /** @var Request $this */
            $value = (int) $this->query('per_page', $default);

            return in_array($value, AppServiceProvider::ALLOWED_PER_PAGE, true) ? $value : $default;
        });
    }
}
