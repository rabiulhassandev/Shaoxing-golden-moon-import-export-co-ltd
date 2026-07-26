<?php

namespace App\Providers;

use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\View as ViewFacade;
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
        $this->shareSiteSettings();
    }

    /**
     * Keeps the settings lookup out of the Blade templates that need it.
     * SiteSetting::current() memoises, so this costs one query per request.
     */
    private function shareSiteSettings(): void
    {
        ViewFacade::composer(
            ['components.site.header', 'components.site.footer', 'pages.*'],
            fn (View $view) => $view->with('settings', SiteSetting::current()),
        );
    }
}
