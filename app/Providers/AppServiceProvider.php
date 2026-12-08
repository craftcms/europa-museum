<?php

namespace App\Providers;

use CraftCms\Cms\Support\Facades\ProjectConfig;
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
        // The hosted demos' project files are read-only, so they set
        // WRITE_PROJECT_CONFIG_YAML=false to keep project config changes in the database.
        ProjectConfig::writeYamlAutomatically((bool) env('WRITE_PROJECT_CONFIG_YAML', true));
    }
}
