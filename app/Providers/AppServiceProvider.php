<?php

namespace App\Providers;

use App\Models\Document;
use App\Policies\DocumentPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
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
        // Register Document Policy
        Gate::policy(Document::class, DocumentPolicy::class);

        // Dynamically set APP_URL based on the incoming request.
        // This ensures asset URLs work correctly regardless of which IP/host
        // the app is accessed from (localhost, LAN IP, etc.).
        if ($this->app->runningInConsole() === false) {
            $request = $this->app['request'];
            $baseUrl = $request->getScheme() . '://' . $request->getHttpHost();
            URL::forceRootUrl($baseUrl);
            $this->app['config']->set('app.asset_url', $baseUrl);
        }
    }
}
